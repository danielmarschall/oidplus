<?php

/*
 * OIDplus 2.0
 * Copyright 2019 - 2026 Daniel Marschall, ViaThinkSoft
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace ViaThinkSoft\OIDplus\Plugins\AdminPages\Colors;

use ViaThinkSoft\OIDplus\Core\OIDplus;
use ViaThinkSoft\OIDplus\Core\OIDplusConfig;
use ViaThinkSoft\OIDplus\Core\OIDplusException;
use ViaThinkSoft\OIDplus\Core\OIDplusHtmlException;
use ViaThinkSoft\OIDplus\Core\OIDplusPagePluginAdmin;

// phpcs:disable PSR1.Files.SideEffects
\defined('INSIDE_OIDPLUS') or die;
// phpcs:enable PSR1.Files.SideEffects

class OIDplusPageAdminColors extends OIDplusPagePluginAdmin {

	/**
	 * @param array $head_elems
	 * @return void
	 * @throws OIDplusException
	 */
	public function htmlHeaderUpdate(array &$head_elems): void {
		foreach ($head_elems as &$line) {
			if (strpos($line,'oidplus.min.css.php') !== false) {
				$add_css_args = array();
				$add_css_args[] = 'theme='.urlencode(OIDplus::config()->getValue('design','default'));
				$add_css_args[] = 'color_mode='.urlencode(OIDplus::config()->getValue('color_mode','auto'));
				$add_css_args[] = 'h_shift='.urlencode(number_format(OIDplus::config()->getValue('color_hue_shift',0)/360,5,'.',''));
				$add_css_args[] = 's_shift='.urlencode(number_format(OIDplus::config()->getValue('color_sat_shift',0)/100,5,'.',''));
				$add_css_args[] = 'v_shift='.urlencode(number_format(OIDplus::config()->getValue('color_val_shift',0)/100,5,'.',''));
				if (count($add_css_args) > 0) {
					$line = str_replace('oidplus.min.css.php?', 'oidplus.min.css.php&', $line);
					$line = str_replace('oidplus.min.css.php', 'oidplus.min.css.php?'.htmlentities(implode('&',$add_css_args)), $line);
				}
			}

			if ((stripos($line,'<meta') !== false) && (stripos($line,'name="theme-color"') !== false)) {
				if (preg_match('@content="(.+)"@ismU', $line, $m)) {
					$theme_color = $m[1];
					$hs = OIDplus::config()->getValue('color_hue_shift',0)/360;
					$ss = OIDplus::config()->getValue('color_sat_shift',0)/100;
					$vs = OIDplus::config()->getValue('color_val_shift',0)/100;
					$theme_color = changeHueOfCSS($theme_color, $hs, $ss, $vs); // "changeHueOfCSS" can also change a single color value if it has the form #xxyyzz or #xyz
					$line = preg_replace('@content="(.+)"@ismU', 'content="'.$theme_color.'"', $line);

				}
			}
		}
		unset($line);
	}

	/**
	 * @param array $params
	 * @return array
	 * @throws OIDplusException
	 */
	private function action_Update(array $params): array {
		if (!OIDplus::authUtils()->isAdminLoggedIn()) {
			throw new OIDplusHtmlException(_L('You need to <a %1>log in</a> as administrator.',OIDplus::gui()->link('oidplus:login$admin')), null, 401);
		}

		_CheckParamExists($params, 'hue_shift');
		_CheckParamExists($params, 'sat_shift');
		_CheckParamExists($params, 'val_shift');
		_CheckParamExists($params, 'color_mode');
		_CheckParamExists($params, 'theme');

		OIDplus::config()->setValue('color_hue_shift', $params['hue_shift']);
		OIDplus::config()->setValue('color_sat_shift', $params['sat_shift']);
		OIDplus::config()->setValue('color_val_shift', $params['val_shift']);
		OIDplus::config()->setValue('color_mode',      $params['color_mode']);
		OIDplus::config()->setValue('design',          $params['theme']);

		OIDplus::logger()->log("V2:[OK/INFO]A", "Changed system color theme");

		return array("status" => 0);
	}

	/**
	 * @param string $actionID
	 * @param array $params
	 * @return array
	 * @throws OIDplusException
	 */
	public function action(string $actionID, array $params): array {
		if ($actionID == 'color_update') {
			return $this->action_Update($params);
		} else {
			return parent::action($actionID, $params);
		}
	}

	/**
	 * @param bool $html
	 * @return void
	 * @throws OIDplusException
	 */
	public function init(bool $html=true): void {
		OIDplus::config()->prepareConfigKey('color_hue_shift', 'HSV Hue shift of CSS colors (-360..360)', '0', OIDplusConfig::PROTECTION_EDITABLE, function($value) {
			if (!is_numeric($value) || ($value < -360) || ($value > 360)) {
				throw new OIDplusException(_L('Please enter a valid value.'));
			}
		});
		OIDplus::config()->prepareConfigKey('color_sat_shift', 'HSV Saturation shift of CSS colors (-100..100)', '0', OIDplusConfig::PROTECTION_EDITABLE, function($value) {
			if (!is_numeric($value) || ($value < -100) || ($value > 100)) {
				throw new OIDplusException(_L('Please enter a valid value.'));
			}
		});
		OIDplus::config()->prepareConfigKey('color_val_shift', 'HSV Value shift of CSS colors (-100..100)', '0', OIDplusConfig::PROTECTION_EDITABLE, function($value) {
			if (!is_numeric($value) || ($value < -100) || ($value > 100)) {
				throw new OIDplusException(_L('Please enter a valid value.'));
			}
		});
		OIDplus::config()->prepareConfigKey('color_mode', 'Color mode (auto, light, dark)', 'auto', OIDplusConfig::PROTECTION_EDITABLE, function($value) {
			if (($value != 'auto') && ($value != 'light') && ($value != 'dark')) {
				throw new OIDplusException(_L('Please enter a valid value (auto, light, dark).'));
			}
		});
		OIDplus::config()->prepareConfigKey('design', 'Which design to use (must exist in plugins/[vendorname]/design/)?', 'default', OIDplusConfig::PROTECTION_EDITABLE, function($value) {
			$good = true;
			if (strpos($value,'/') !== false) $good = false;
			if (strpos($value,'\\') !== false) $good = false;
			if (strpos($value,'..') !== false) $good = false;
			if (!$good) {
				throw new OIDplusException(_L('Invalid design folder name. Do only enter a folder name, not an absolute or relative path'));
			}

			if (!wildcard_is_dir(OIDplus::localpath().'plugins/'.'*'.'/design/'.$value)) {
				throw new OIDplusException(_L('The design "%1" does not exist in plugin directory %2',$value,'plugins/[vendorname]/design/'));
			}
		});
		OIDplus::config()->prepareConfigKey('oobe_colors_done', '"Out Of Box Experience" wizard for OIDplusPageAdminColors done once?', '0', OIDplusConfig::PROTECTION_HIDDEN, function($value) {});

		// Obsolete
		OIDplus::config()->delete('color_invert');
		OIDplus::config()->delete('oobe_colors_done');
	}

	/**
	 * @param string $id
	 * @param array $out
	 * @param bool $handled
	 * @return void
	 * @throws OIDplusException
	 */
	public function gui(string $id, array &$out, bool &$handled): void {
		if ($id === 'oidplus:colors') {
			$handled = true;
			$out['title'] = _L('Design');
			$out['icon']  = OIDplus::webpath(__DIR__,OIDplus::PATH_RELATIVE).'img/main_icon.png';

			if (!OIDplus::authUtils()->isAdminLoggedIn()) {
				throw new OIDplusHtmlException(_L('You need to <a %1>log in</a> as administrator.',OIDplus::gui()->link('oidplus:login$admin')), $out['title'], 401);
			}

			$out['text']  = '<br><p>';
			$out['text'] .= '  <label for="theme">'._L('Design').':</label>';
			$out['text'] .= '  <select name="theme" id="theme">';
			foreach (OIDplus::getDesignPlugins() as $plugin) {
				$plugin_id = $plugin->id();
				$selected = $plugin_id == OIDplus::config()->getValue('design') ? ' selected="true"' : '';
				$out['text'] .= '<option value="'.htmlentities($plugin_id).'"'.$selected.'>'.htmlentities($plugin->getManifest()->getName()).'</option>';
			}
			$out['text'] .= '  </select>';
			$out['text'] .= '</p>';

			$out['text'] .= '<br><p>';
			$out['text'] .= '  <label for="hshift">'._L('Hue shift').':</label>';
			$out['text'] .= '  <input type="text" id="hshift" readonly style="border:0; background:transparent; font-weight:bold;">';
			$out['text'] .= '</p>';
			$out['text'] .= '<div id="slider-hshift"></div>';

			$out['text'] .= '<br><p>';
			$out['text'] .= '  <label for="sshift">'._L('Saturation shift').':</label>';
			$out['text'] .= '  <input type="text" id="sshift" readonly style="border:0; background:transparent; font-weight:bold;">';
			$out['text'] .= '</p>';
			$out['text'] .= '<div id="slider-sshift"></div>';

			$out['text'] .= '<br><p>';
			$out['text'] .= '  <label for="vshift">'._L('Value shift').':</label>';
			$out['text'] .= '  <input type="text" id="vshift" readonly style="border:0; background:transparent; font-weight:bold;">';
			$out['text'] .= '</p>';
			$out['text'] .= '<div id="slider-vshift"></div>';

			$out['text'] .= '<p><div><label for="cmode">'._L('Color mode').':</label>';
			$out['text'] .= '  <select id="cmode">';
			$out['text'] .= '    <option value="auto">'._L('Automatic (browser setting)').'</option>';
			$out['text'] .= '    <option value="light">'._L('Light color mode').'</option>';
			$out['text'] .= '    <option value="dark">'._L('Dark color mode').'</option>';
			$out['text'] .= '  </select></div></p>';

			$out['text'] .= '<script>';
			$out['text'] .= 'if (OIDplusPageAdminColors.hue_shift == null) OIDplusPageAdminColors.hue_shift = OIDplusPageAdminColors.hue_shift_saved = '.OIDplus::config()->getValue('color_hue_shift').";\n";
			$out['text'] .= 'if (OIDplusPageAdminColors.sat_shift == null) OIDplusPageAdminColors.sat_shift = OIDplusPageAdminColors.sat_shift_saved = '.OIDplus::config()->getValue('color_sat_shift').";\n";
			$out['text'] .= 'if (OIDplusPageAdminColors.val_shift == null) OIDplusPageAdminColors.val_shift = OIDplusPageAdminColors.val_shift_saved = '.OIDplus::config()->getValue('color_val_shift').";\n";
			$out['text'] .= 'if (OIDplusPageAdminColors.color_mode == null) OIDplusPageAdminColors.color_mode = OIDplusPageAdminColors.color_mode_saved = '.js_escape(OIDplus::config()->getValue('color_mode')).";\n";
			$out['text'] .= 'if (OIDplusPageAdminColors.activetheme == null) OIDplusPageAdminColors.activetheme_saved = '.js_escape(OIDplus::config()->getValue('design')).";\n";
			$out['text'] .= 'OIDplusPageAdminColors.setup_color_sliders();';
			$out['text'] .= '</script>';

			$out['text'] .= '<br>';
			$out['text'] .= '<input type="button" onclick="OIDplusPageAdminColors.color_reset_sliders_cfg()" value="'._L('Reset to last saved config').'">'.str_repeat('&nbsp;',5);
			$out['text'] .= '<input type="button" onclick="OIDplusPageAdminColors.color_reset_sliders_factory()" value="'._L('Reset default setting').'">'.str_repeat('&nbsp;',5);
			$out['text'] .= '<input type="button" onclick="OIDplusPageAdminColors.test_color_theme()" value="'._L('Test').'">'.str_repeat('&nbsp;',5);
			$out['text'] .= '<input type="button" onclick="OIDplusPageAdminColors.crudActionColorUpdate()" value="'._L('Set permanently').'">';
		}
	}

	/**
	 * @param array $json
	 * @param string|null $ra_email
	 * @param bool $nonjs
	 * @param string $req_goto
	 * @return bool
	 * @throws OIDplusException
	 */
	public function tree(array &$json, ?string $ra_email=null, bool $nonjs=false, string $req_goto=''): bool {
		if (!OIDplus::authUtils()->isAdminLoggedIn()) return false;

                if (file_exists(__DIR__.'/img/main_icon16.png')) {
                        $tree_icon = OIDplus::webpath(__DIR__,OIDplus::PATH_RELATIVE).'img/main_icon16.png';
                } else {
                        $tree_icon = null; // default icon (folder)
                }

                $json[] = array(
                        'id' => 'oidplus:colors',
                        'icon' => $tree_icon,
                        'text' => _L('Design')
                );

                return true;
	}

	/**
	 * @param string $request
	 * @return array|false
	 */
	public function tree_search(string $request) {
		return false;
	}

}
