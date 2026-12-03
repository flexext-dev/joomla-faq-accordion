<?php
/**
 * @package     FlexExt.FaqBox
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace FlexExt\Module\FaqBox\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\Registry\Registry;

class FaqBoxHelper
{
    /**
     * Normalize subform FAQ items into a clean list.
     *
     * @return array<int, array{question: string, answer: string, badge: string}>
     */
    public function getFaqItems(Registry $params): array
    {
        $raw = $params->get('items');
        if (is_object($raw)) {
            $raw = get_object_vars($raw);
        }

        if (!is_array($raw) || empty($raw)) {
            return [];
        }

        $items = [];
        foreach ($raw as $entry) {
            if (is_object($entry)) {
                $entry = get_object_vars($entry);
            }
            if (!is_array($entry)) {
                continue;
            }
            $q = trim((string) ($entry['question'] ?? ''));
            $a = trim((string) ($entry['answer'] ?? ''));
            $b = trim((string) ($entry['badge'] ?? ''));

            if ($q === '' || $a === '') {
                continue;
            }

            $items[] = [
                'question' => $q,
                'answer'   => $a,
                'badge'    => $b,
            ];
        }

        return $items;
    }

    /**
     * Build a valid Schema.org FAQPage JSON-LD payload.
     *
     * @param  array<int, array{question: string, answer: string, badge: string}> $items
     */
    public function buildFaqSchemaJson(array $items): string
    {
        if (empty($items)) {
            return '';
        }

        $entities = [];
        foreach ($items as $item) {
            $plainAnswer = trim(preg_replace('/\s+/', ' ', strip_tags($item['answer'])) ?? '');
            if ($plainAnswer === '') {
                continue;
            }
            $entities[] = [
                '@type'          => 'Question',
                'name'           => $item['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $plainAnswer,
                ],
            ];
        }

        if (empty($entities)) {
            return '';
        }

        $payload = [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => $entities,
        ];

        $json = json_encode(
            $payload,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );

        return is_string($json) ? $json : '';
    }
}
