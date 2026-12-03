<?php
/**
 * @package     FlexExt.FaqBox
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace FlexExt\Module\FaqBox\Site\Field;

\defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;

class FaqboxdashboardField extends FormField
{
    protected $type = 'Faqboxdashboard';

    protected function getInput(): string
    {
        $title    = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_TITLE'), ENT_QUOTES, 'UTF-8');
        $subtitle = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_SUBTITLE'), ENT_QUOTES, 'UTF-8');
        $included = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_INCLUDED'), ENT_QUOTES, 'UTF-8');
        $f1       = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_F1'), ENT_QUOTES, 'UTF-8');
        $f2       = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_F2'), ENT_QUOTES, 'UTF-8');
        $f3       = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_F3'), ENT_QUOTES, 'UTF-8');
        $f4       = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_F4'), ENT_QUOTES, 'UTF-8');
        $proTitle = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_PRO_TITLE'), ENT_QUOTES, 'UTF-8');
        $proDesc  = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_PRO_DESC'), ENT_QUOTES, 'UTF-8');
        $proCta   = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_PRO_CTA'), ENT_QUOTES, 'UTF-8');
        $docsCta  = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_DASH_DOCS_CTA'), ENT_QUOTES, 'UTF-8');

        return <<<HTML
<style>
.flx-fqdash-wrap{
    --flx-fd-bg:#ffffff;
    --flx-fd-surface:#f8fafc;
    --flx-fd-border:#cbd5e1;
    --flx-fd-text:#0f172a;
    --flx-fd-muted:#475569;
    --flx-fd-accent:#1d4ed8;
    --flx-fd-btn-bg:#1d4ed8;
    --flx-fd-btn-text:#ffffff;
    --flx-fd-badge-bg:#dbeafe;
    --flx-fd-badge-text:#1e40af;
    background-color:var(--flx-fd-bg);
    color:var(--flx-fd-text);
    border:1px solid var(--flx-fd-border);
    border-radius:12px;
    padding:20px;
    max-width:860px;
    font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
}
[data-bs-theme="dark"] .flx-fqdash-wrap,
[data-color-scheme="dark"] .flx-fqdash-wrap,
.dark .flx-fqdash-wrap{
    --flx-fd-bg:#0f172a;
    --flx-fd-surface:#1e293b;
    --flx-fd-border:#334155;
    --flx-fd-text:#f8fafc;
    --flx-fd-muted:#cbd5e1;
    --flx-fd-accent:#93c5fd;
    --flx-fd-btn-bg:#2563eb;
    --flx-fd-btn-text:#ffffff;
    --flx-fd-badge-bg:#1e3a8a;
    --flx-fd-badge-text:#dbeafe;
}
@media (prefers-color-scheme:dark){
    html:not([data-bs-theme="light"]):not([data-color-scheme="light"]) .flx-fqdash-wrap{
        --flx-fd-bg:#0f172a;
        --flx-fd-surface:#1e293b;
        --flx-fd-border:#334155;
        --flx-fd-text:#f8fafc;
        --flx-fd-muted:#cbd5e1;
        --flx-fd-accent:#93c5fd;
        --flx-fd-btn-bg:#2563eb;
        --flx-fd-btn-text:#ffffff;
        --flx-fd-badge-bg:#1e3a8a;
        --flx-fd-badge-text:#dbeafe;
    }
}
.flx-fqdash-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px;}
.flx-fqdash-title{margin:0;font-size:1.25rem;font-weight:700;color:var(--flx-fd-text);background-color:transparent;}
.flx-fqdash-sub{margin:4px 0 0;font-size:.95rem;color:var(--flx-fd-muted);background-color:transparent;}
.flx-fqdash-badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:.78rem;font-weight:700;background-color:var(--flx-fd-badge-bg);color:var(--flx-fd-badge-text);}
.flx-fqdash-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;}
.flx-fqdash-card{background-color:var(--flx-fd-surface);color:var(--flx-fd-text);border:1px solid var(--flx-fd-border);border-radius:10px;padding:16px;}
.flx-fqdash-card h4{margin:0 0 10px;font-size:1rem;font-weight:700;color:var(--flx-fd-text);background-color:transparent;}
.flx-fqdash-list{margin:0;padding-left:18px;color:var(--flx-fd-muted);background-color:transparent;line-height:1.6;}
.flx-fqdash-list li{margin-bottom:4px;}
.flx-fqdash-desc{margin:0 0 14px;font-size:.92rem;color:var(--flx-fd-muted);background-color:transparent;line-height:1.55;}
.flx-fqdash-actions{display:flex;flex-wrap:wrap;gap:10px;}
.flx-fqdash-btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:8px;font-size:.88rem;font-weight:600;text-decoration:none;background-color:var(--flx-fd-btn-bg);color:var(--flx-fd-btn-text);border:1px solid var(--flx-fd-btn-bg);}
.flx-fqdash-btn:hover,.flx-fqdash-btn:focus-visible{filter:brightness(1.08);color:var(--flx-fd-btn-text);outline:2px solid var(--flx-fd-accent);outline-offset:2px;}
.flx-fqdash-btn-alt{background-color:var(--flx-fd-bg);color:var(--flx-fd-accent);border:1px solid var(--flx-fd-border);}
.flx-fqdash-btn-alt:hover,.flx-fqdash-btn-alt:focus-visible{color:var(--flx-fd-accent);border-color:var(--flx-fd-accent);}
</style>
<div class="flx-fqdash-wrap">
    <div class="flx-fqdash-head">
        <div>
            <h3 class="flx-fqdash-title">{$title}</h3>
            <p class="flx-fqdash-sub">{$subtitle}</p>
        </div>
        <span class="flx-fqdash-badge">v1.0.0 &middot; Joomla 4 / 5 / 6</span>
    </div>
    <div class="flx-fqdash-grid">
        <div class="flx-fqdash-card">
            <h4>{$included}</h4>
            <ul class="flx-fqdash-list">
                <li>{$f1}</li>
                <li>{$f2}</li>
                <li>{$f3}</li>
                <li>{$f4}</li>
            </ul>
        </div>
        <div class="flx-fqdash-card">
            <h4>{$proTitle}</h4>
            <p class="flx-fqdash-desc">{$proDesc}</p>
            <div class="flx-fqdash-actions">
                <a class="flx-fqdash-btn" href="https://flexext.dev/en-gb/product/joomla-faq-knowledge-base-pro" target="_blank" rel="noopener noreferrer">{$proCta}</a>
                <a class="flx-fqdash-btn flx-fqdash-btn-alt" href="https://flexext.dev/en-gb/product/joomla-faq-accordion-free" target="_blank" rel="noopener noreferrer">{$docsCta}</a>
            </div>
        </div>
    </div>
</div>
HTML;
    }
}
