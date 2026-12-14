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

$digits = str_split((string) $target);
$groups = [];

foreach ($digits as $index => $digit) {
    $groups[] = (int) $digit;
    $remaining = count($digits) - $index - 1;

    if ($remaining > 0 && $remaining % 3 === 0 && $separator !== '') {
        $groups[] = $separator;
    }
}

$formattedTarget = number_format($target, 0, '.', $separator);
?>

<output class="countup" aria-label="<?php echo htmlspecialchars($prefix . $formattedTarget . $suffix, ENT_QUOTES, 'UTF-8'); ?>">
    <span class="countup__prefix" aria-hidden="true"><?php echo htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8'); ?></span>
    <span class="countup__static" aria-hidden="true"><?php echo htmlspecialchars($formattedTarget, ENT_QUOTES, 'UTF-8'); ?></span>
    <span class="countup__reels" aria-hidden="true">
        <?php foreach ($groups as $item) : ?>
            <?php if (is_string($item)) : ?>
                <span class="countup__separator"><?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?></span>
            <?php else : ?>
                <span class="countup__digit">
                    <span class="countup__track" style="--countup-end: -<?php echo $item; ?>em">
                        <?php for ($number = 0; $number <= 9; $number++) : ?>
                            <span><?php echo $number; ?></span>
                        <?php endfor; ?>
                    </span>
                </span>
            <?php endif; ?>
        <?php endforeach; ?>
    </span>
    <span class="countup__suffix" aria-hidden="true"><?php echo htmlspecialchars($suffix, ENT_QUOTES, 'UTF-8'); ?></span>
</output>
