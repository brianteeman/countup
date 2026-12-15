<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_countup
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

$target      = max(0, (int) $params->get('target', 0));
$prefix      = (string) $params->get('prefix', '');
$suffix      = (string) $params->get('suffix', '');
$separator   = (string) $params->get('separator', ',');
$separator   = $separator === 'none' ? '' : $separator;
$label       = (string) $params->get('label', '');
$description = (string) $params->get('description', '');
$link        = (string) $params->get('link', '');
$fontSize       = max(1, min(10, (float) $params->get('font_size', 3)));
$backgroundColor = (string) $params->get('background_color', '');
$backgroundImage = (string) $params->get('background_image', '');
$fontColor       = (string) $params->get('font_color', '');

$styles = [
    '--countup-font-size: ' . $fontSize . 'em',
];

if ($backgroundColor !== '') {
    $styles[] = '--countup-background-color: ' . htmlspecialchars($backgroundColor, ENT_QUOTES, 'UTF-8');
}

if ($backgroundImage !== '') {
    $styles[] = '--countup-background-image: url("' . htmlspecialchars($backgroundImage, ENT_QUOTES, 'UTF-8') . '")';
}

if ($fontColor !== '') {
    $styles[] = '--countup-font-color: ' . htmlspecialchars($fontColor, ENT_QUOTES, 'UTF-8');
}

$styleAttribute = implode('; ', $styles);

$digits = str_split((string) $target);
$numberOfDigits = count($digits);
$formattedTarget = number_format($target, 0, '.', $separator);
$accessibleLabel = $prefix . $formattedTarget . $suffix . ($label !== '' ? ' ' . $label : '');
?>

<div class="countup" style="<?php echo $styleAttribute; ?>">
    <output class="countup__value" aria-label="<?php echo htmlspecialchars($accessibleLabel, ENT_QUOTES, 'UTF-8'); ?>">
        <span class="countup__prefix" aria-hidden="true"><?php echo htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8'); ?></span>
        <span class="countup__number" style="--target: <?php echo $target; ?>; --value: <?php echo $target; ?>; --countup-width: <?php echo strlen($formattedTarget); ?>ch" aria-hidden="true">
            <?php foreach ($digits as $index => $digit) : ?>
                <?php
                $place = 10 ** ($numberOfDigits - $index - 1);
                $remaining = $numberOfDigits - $index - 1;
                ?>
                <span class="countup__digit" style="--place: <?php echo $place; ?>"></span>
                <?php if ($remaining > 0 && $remaining % 3 === 0 && $separator !== '') : ?>
                    <span class="countup__separator" style="--place: <?php echo $place; ?>"><?php echo htmlspecialchars($separator, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </span>
        <span class="countup__suffix" aria-hidden="true"><?php echo htmlspecialchars($suffix, ENT_QUOTES, 'UTF-8'); ?></span>
    </output>
    <?php if ($label !== '') : ?>
        <div class="countup__label"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($description !== '') : ?>
        <div class="countup__description"><?php echo nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')); ?></div>
    <?php endif; ?>
    <?php if ($link !== '') : ?>
        <a class="countup__link" href="<?php echo htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?></a>
    <?php endif; ?>
</div>
