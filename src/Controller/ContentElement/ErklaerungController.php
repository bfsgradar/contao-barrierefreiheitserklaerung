<?php

declare(strict_types=1);

namespace Bfsgradar\ContaoBarrierefreiheitserklaerung\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\StringUtil;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/** Gibt die Erklärung mit den Angaben nach Anlage 3 BFSG aus. */
#[AsContentElement('bfsg_erklaerung', category: 'texts', template: 'content_element/bfsg_erklaerung')]
final class ErklaerungController extends AbstractContentElementController
{
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        // Contao speichert Eingaben teilweise als HTML-Entities, Twig maskiert selbst.
        $text = static fn (string $feld): string => trim(StringUtil::decodeEntities((string) $model->{'bfsg_'.$feld}));

        $fehlend = array_values(array_filter(
            ['website', 'unternehmen', 'anschrift', 'email', 'leistung', 'datum'],
            static fn (string $feld): bool => $text($feld) === '',
        ));

        // Fehlt eine Pflichtangabe, erscheint gar keine Erklärung statt einer unvollständigen.
        if ($fehlend !== [] && !$this->isBackendScope($request)) {
            return new Response();
        }

        $barrieren = array_values(array_filter(
            array_map(trim(...), preg_split('/\R/u', $text('barrieren')) ?: []),
            static fn (string $b): bool => $b !== '',
        ));
        $stand = \in_array($text('stand'), ['voll', 'nicht'], true) ? $text('stand') : 'teil';
        // „Vollständig vereinbar“ und eine Liste bekannter Barrieren widersprechen sich.
        if ($stand === 'voll' && $barrieren !== []) {
            $stand = 'teil';
        }

        $ueberschrift = StringUtil::deserialize($model->headline, true);
        $ebene = trim((string) ($ueberschrift['value'] ?? '')) === ''
            ? 1
            : (int) substr((string) ($ueberschrift['unit'] ?? 'h2'), 1);

        $template->set('fehlend', $fehlend);
        // Überschriften der Abschnitte: eine Ebene unter der Überschrift des Elements.
        $template->set('stufe', max(2, min(6, $ebene + 1)));
        $template->set('erklaerung', [
            'website' => $text('website'),
            'unternehmen' => $text('unternehmen'),
            'anschrift' => $text('anschrift'),
            'email' => $text('email'),
            'telefon' => $text('telefon'),
            'leistung' => $text('leistung'),
            'umsetzung' => $text('umsetzung'),
            'land' => $text('land') === 'at' ? 'at' : 'de',
            'stand' => $stand,
            'barrieren' => $barrieren,
            'datum' => (int) $text('datum'),
            'hinweis' => (bool) $model->bfsg_hinweis,
        ]);

        return $template->getResponse();
    }
}
