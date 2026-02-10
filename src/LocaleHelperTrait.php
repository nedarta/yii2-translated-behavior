<?php
/**
 * @link https://github.com/LAV45/yii2-translated-behavior
 * @copyright Copyright (c) 2015 LAV45!
 * @author Alexey Loban <lav451@gmail.com>
 * @license http://opensource.org/licenses/BSD-3-Clause
 */

namespace nedarta\translate;

use Locale;

trait LocaleHelperTrait
{
    /**
     * @var \Closure|null
     */
    public ?\Closure $primaryLanguage = null;

    /**
     * @param string $locale `en-EN`, `ru-RU`
     * @return string en or ru
     */
    public function getPrimaryLanguage(string $locale): string
    {
        if ($this->primaryLanguage !== null) {
            return ($this->primaryLanguage)($locale);
        }
        return extension_loaded('intl') ?
            Locale::getPrimaryLanguage($locale) : substr($locale, 0, 2);
    }
}