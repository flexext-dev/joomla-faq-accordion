<?php
/**
 * @package     FlexExt.FaqBox
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace FlexExt\Module\FaqBox\Site\Dispatcher;

\defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Helper\HelperFactoryAwareInterface;
use Joomla\CMS\Helper\HelperFactoryAwareTrait;

class Dispatcher extends AbstractModuleDispatcher implements HelperFactoryAwareInterface
{
    use HelperFactoryAwareTrait;

    protected function getLayoutData(): array
    {
        $data   = parent::getLayoutData();
        $params = $data['params'];

        $helper = $this->getHelperFactory()->getHelper('FaqBoxHelper');
        $items  = $helper->getFaqItems($params);

        $data['items']          = $items;
        $data['schemaJson']     = (int) $params->get('enable_schema', 1) === 1 ? $helper->buildFaqSchemaJson($items) : '';
        $data['sectionHeading'] = trim((string) $params->get('section_heading', ''));
        $data['enableSearch']   = (int) $params->get('enable_search', 1) === 1;
        $data['enableControls'] = (int) $params->get('enable_controls', 1) === 1;
        $data['accordionMode']  = (string) $params->get('accordion_mode', 'single') === 'multi' ? 'multi' : 'single';
        $data['openFirst']      = (int) $params->get('open_first', 1) === 1;
        $data['themeMode']      = in_array((string) $params->get('theme_mode', 'auto'), ['auto', 'light', 'dark'], true)
            ? (string) $params->get('theme_mode', 'auto')
            : 'auto';
        $data['moduleId']       = (int) ($data['module']->id ?? 0);

        return $data;
    }
}
