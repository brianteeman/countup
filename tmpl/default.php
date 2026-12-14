<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_countup
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

$target    = max(0, (int) $params->get('target', 0));
$prefix    = (string) $params->get('prefix', '');
$suffix    = (string) $params->get('suffix', '');
$separator = (string) $params->get('separator', ',');
$separator = $separator === 'none' ? '' : $separator;

$digits = str_split((string) $target);
$numberOfDigits = count($digits);
$formattedTarget = number_format($target, 0, '.', $separator);
?>

<output class="countup" aria-label="<?php echo htmlspecialchars($prefix . $formattedTarget . $suffix, ENT_QUOTES, 'UTF-8'); ?>">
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
