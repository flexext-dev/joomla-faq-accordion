<?php
/**
 * @package     FlexExt.FaqBox
 * @copyright   (C) 2026 FlexExt. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

if (empty($items)) {
    return;
}

$wa = $app->getDocument()->getWebAssetManager();
$wa->registerAndUseStyle(
    'mod_flexext_faqbox.style',
    Uri::root(true) . '/media/mod_flexext_faqbox/css/faqbox.css',
    [],
    ['version' => '1.0.0']
);
$wa->registerAndUseScript(
    'mod_flexext_faqbox.script',
    Uri::root(true) . '/media/mod_flexext_faqbox/js/faqbox.js',
    [],
    ['defer' => true, 'version' => '1.0.0']
);

$rootId         = 'flx-faqbox-' . (int) $moduleId;
$searchPlaceholder = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_SEARCH_PLACEHOLDER'), ENT_QUOTES, 'UTF-8');
$searchAria     = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_SEARCH_ARIA'), ENT_QUOTES, 'UTF-8');
$expandLabel    = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_EXPAND_ALL'), ENT_QUOTES, 'UTF-8');
$collapseLabel  = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_COLLAPSE_ALL'), ENT_QUOTES, 'UTF-8');
$emptyMsg       = htmlspecialchars(Text::_('MOD_FLEXEXT_FAQBOX_NO_RESULTS'), ENT_QUOTES, 'UTF-8');
?>
<section
    id="<?php echo $rootId; ?>"
    class="flx-fq"
    data-flx-faqbox="1"
    data-flx-mode="<?php echo htmlspecialchars((string) $accordionMode, ENT_QUOTES, 'UTF-8'); ?>"
    data-flx-theme="<?php echo htmlspecialchars((string) $themeMode, ENT_QUOTES, 'UTF-8'); ?>"
    aria-label="<?php echo htmlspecialchars($sectionHeading !== '' ? $sectionHeading : Text::_('MOD_FLEXEXT_FAQBOX'), ENT_QUOTES, 'UTF-8'); ?>"
>
    <?php if ($sectionHeading !== '' || $enableSearch || $enableControls) : ?>
        <div class="flx-fq-toolbar">
            <?php if ($sectionHeading !== '') : ?>
                <h2 class="flx-fq-heading"><?php echo htmlspecialchars($sectionHeading, ENT_QUOTES, 'UTF-8'); ?></h2>
            <?php endif; ?>

            <div class="flx-fq-tools">
                <?php if ($enableSearch) : ?>
                    <div class="flx-fq-search-wrap">
                        <input
                            type="search"
                            class="flx-fq-search"
                            data-flx-fq-search="1"
                            placeholder="<?php echo $searchPlaceholder; ?>"
                            aria-label="<?php echo $searchAria; ?>"
                            autocomplete="off"
                        />
                    </div>
                <?php endif; ?>

                <?php if ($enableControls) : ?>
                    <div class="flx-fq-actions">
                        <button type="button" class="flx-fq-ctrl-btn" data-flx-fq-expand="1"><?php echo $expandLabel; ?></button>
                        <button type="button" class="flx-fq-ctrl-btn" data-flx-fq-collapse="1"><?php echo $collapseLabel; ?></button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="flx-fq-list">
        <?php foreach ($items as $idx => $item) :
            $isOpen   = $openFirst && $idx === 0;
            $btnId    = $rootId . '-btn-' . $idx;
            $panelId  = $rootId . '-panel-' . $idx;
            $qSafe    = htmlspecialchars((string) $item['question'], ENT_QUOTES, 'UTF-8');
            $badgeSafe = htmlspecialchars((string) $item['badge'], ENT_QUOTES, 'UTF-8');
            $plainTxt = mb_strtolower(trim($item['question'] . ' ' . strip_tags((string) $item['answer']) . ' ' . $item['badge']));
            ?>
            <article class="flx-fq-item<?php echo $isOpen ? ' is-open' : ''; ?>" data-flx-fq-item="1" data-flx-fq-haystack="<?php echo htmlspecialchars($plainTxt, ENT_QUOTES, 'UTF-8'); ?>">
                <h3 class="flx-fq-qhead">
                    <button
                        type="button"
                        id="<?php echo $btnId; ?>"
                        class="flx-fq-trigger"
                        data-flx-fq-trigger="1"
                        aria-expanded="<?php echo $isOpen ? 'true' : 'false'; ?>"
                        aria-controls="<?php echo $panelId; ?>"
                    >
                        <span class="flx-fq-qwrap">
                            <?php if ($badgeSafe !== '') : ?>
                                <span class="flx-fq-badge"><?php echo $badgeSafe; ?></span>
                            <?php endif; ?>
                            <span class="flx-fq-qtext"><?php echo $qSafe; ?></span>
                        </span>
                        <span class="flx-fq-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 16 16" focusable="false">
                                <path d="M3.5 6L8 10.5L12.5 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                </h3>
                <div
                    id="<?php echo $panelId; ?>"
                    class="flx-fq-panel"
                    role="region"
                    aria-labelledby="<?php echo $btnId; ?>"
                    <?php echo $isOpen ? '' : 'hidden'; ?>
                >
                    <div class="flx-fq-answer">
                        <?php echo nl2br(htmlspecialchars(strip_tags((string) $item['answer']), ENT_QUOTES, 'UTF-8')); ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <p class="flx-fq-empty" data-flx-fq-empty="1" role="status" aria-live="polite" hidden><?php echo $emptyMsg; ?></p>
</section>

<?php if ($schemaJson !== '') : ?>
<script type="application/ld+json"><?php echo $schemaJson; ?></script>
<?php endif; ?>
