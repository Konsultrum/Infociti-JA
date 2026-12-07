<?php
/**
* @version		$Id: helper.php 7274 2007-05-02 17:40:09Z jinx $
* @package		Joomla
* @copyright	Copyright (C) 2005 - 2007 Open Source Matters. All rights reserved.
* @license		GNU/GPL, see LICENSE.php
* Joomla! is free software. This version may have been modified pursuant
* to the GNU General Public License, and as distributed it includes or
* is derivative of works licensed under the GNU General Public License or
* other free or open source software licenses.
* See COPYRIGHT.php for copyright notices and details.
*/

// no direct access
defined('_JEXEC') or die('Restricted access');
if(!defined('_JA_NEWS_')){
	define ('_JA_NEWS_', 1);

	require_once (JPATH_SITE . '/components/com_content/helpers/route.php');

	class modJANewsHelperVM
	{	
		function calModStyle ($cols) {
			$modules = array();
			switch ($cols) {
				case 0: return null;
				break;
				case 1:
					$modules[0]['class'] = "";
					$modules[0]['width'] = "100%";
					$modules[0]['subwidth'] = "100%";
					break;
				case 2:
					$modules[0]['class'] = "-left";
					$modules[0]['width'] = "49.9%";
					$modules[0]['subwidth'] = "95%";
					$modules[1]['class'] = "-right";
					$modules[1]['width'] = "49.9%";
					$modules[1]['subwidth'] = "95%";
					break;
				default:

					$width1 = round(99.6/($cols-0.1), 2);
					$width2 = round((99.6 - $width1*($cols-2))/2, 2);

					for ($i=1; $i<$cols - 1; $i++){
						$modules[$i]['class'] = "-center";
						$modules[$i]['width'] = $width1."%";
						$modules[$i]['subwidth'] = "90%";
					}
					$modules[0]['class'] = "-left";
					$modules[0]['width'] = $width2."%";
					$modules[0]['subwidth'] = "95%";
					$modules[$cols - 1]['class'] = "-right";
					$modules[$cols - 1]['width'] = $width2."%";
					$modules[$cols - 1]['subwidth'] = "95%";
					break;
			}
			return $modules;
		}

		function unhtmlentities($string)
		{
			$trans_tbl = array("&lt;" => "<", "&gt;" => ">", "&amp;" => "&");
			return strtr($string, $trans_tbl);
		}

		function getList( $catid, $items, $ordering)
		{
			global $mainframe;

			$db 	=& JFactory::getDBO();
			$user 	=& JFactory::getUser();
			$aid	= $user->get('aid', 0);

			$contentConfig	= &JComponentHelper::getParams( 'com_content' );
			$noauth			= !$contentConfig->get('shownoauth');

			jimport('joomla.utilities.date');
			$date = new JDate();
			$now = $date->toMySQL();

			$nullDate = $db->getNullDate();
					
			$q  = "SELECT DISTINCT p.product_sku, p.product_id, p.product_name, p.product_s_desc, p.product_thumb_image, c.category_name, c.category_description, c.category_id ";
			$q .= "FROM #__".VM_TABLEPREFIX."_product as p, #__".VM_TABLEPREFIX."_product_category_xref as pcx, #__".VM_TABLEPREFIX."_category as c WHERE ";
			$q .= "p.product_id=pcx.product_id ";
			$q .= "AND c.category_id=pcx.category_id ";
			$q .= "AND c.category_id='$catid' ";
			$q .= "AND p.product_publish='Y' ";
			
			$db->setQuery($q, 0, $items);
			$rows = $db->loadObjectList();			
			
			global $mainframe;
			JPluginHelper::importPlugin('content');
			$dispatcher	   =& JDispatcher::getInstance();
			$params 	   =& $mainframe->getParams('com_content');
			$limitstart	= JRequest::getVar('limitstart', 0, '', 'int');

			for($i=0;$i<count($rows);$i++) {
				$rows[$i]->text = $rows[$i]->product_s_desc;
				$results 		= $dispatcher->trigger('onPrepareContent', array (& $rows[$i], & $params, $limitstart));
				$rows[$i]->product_s_desc = $rows[$i]->text;
			}
			return $rows;
		}

		function getFile($name, $modPath, $tmplPath) {
			if (file_exists(JPATH_SITE.DS.$tmplPath.$name)) {
				return $tmplPath.$name;
			}
			return $modPath.$name;
		}

		function getAllCatIds () {			
			$db 	=& JFactory::getDBO();
			
			$query  = "SELECT category_id as id FROM #__".VM_TABLEPREFIX."_category as c, #__".VM_TABLEPREFIX."_category_xref as cx";
			$query .= " WHERE c.category_publish='Y'";
			$query .= " AND c.category_id=cx.category_child_id";
			$query .= " AND cx.category_parent_id=0";
			$query .= " ORDER BY list_order, category_name ASC";
			
			$db->setquery($query);
			$c = $db->loadObjectList();
			$catids = array();
			if($c){
				foreach($c as $_c) $catids[] = $_c->id;
			}
			
			return $catids;
		}

		function getModuleParameters($modid) {
			$db 	=& JFactory::getDBO();
			$query = "SELECT params FROM #__modules WHERE id = $modid;";
			$db->setQuery($query);
			return $db->loadResult();
		}

		function getItemid($sectionid) {
			$contentConfig	= &JComponentHelper::getParams( 'com_content' );
			$noauth			= !$contentConfig->get('shownoauth');
			$user		=& JFactory::getUser();
			$aid	= $user->get('aid', 0);
			$db 	=& JFactory::getDBO();
			$query = "SELECT id FROM #__menu WHERE `link` like '%option=com_content%view=section%id=$sectionid%'"
			. ' AND published = 1'
			. ($noauth ? ' AND access <= ' .(int) $aid : '');

			$db->setQuery($query);
			return $db->loadResult();
		}
	}

	if (!class_exists('SmartTrim')) {
		class SmartTrim {
			/*
			$hiddenClasses: Class that have property display: none or invisible.
			*/
			function trim($strin, $pos=0, $len=10000, $hiddenClasses = '' ) {
				$strout = trim($strin);
	
				$pattern = '/(<[^>]*>)/';
				$arr = preg_split($pattern, $strout, -1, PREG_SPLIT_DELIM_CAPTURE);
				$left = $pos;
				$length = $len;
				$strout = '';
				for($i=0;$i<count($arr);$i++) {
					$arr[$i] = trim($arr[$i]);
					if ($arr[$i] == '') continue;
					if ($i % 2 == 0) {
						if($left > 0) {
							$t = $arr[$i];
							$arr[$i] = substr($t, $left);
							$left -= (strlen ($t) - strlen ($arr[$i]));
						}
	
						if ($left <= 0) {
							if ($length > 0) {
								$t = $arr[$i];
								$arr[$i] = substr($t, 0, $length);
								$length -= strlen ($arr[$i]);
								if ($length <= 0) {
									$arr[$i] .= '...';
								}
	
							} else {
								$arr[$i] = '';
							}
						}
					}else{
						if (SmartTrim::isHiddenTag ($arr[$i], $hiddenClasses)) {
							if ($endTag = SmartTrim::getCloseTag($arr, $i)){
								while ($i<$endTag) $strout .= $arr[$i++]."\n";
							}
						}
					}
					$strout .= $arr[$i]."\n";
				}
				//echo $strout;
				return SmartTrim::toString($arr, $len);
			}
	
			function isHiddenTag ($tag, $hiddenClasses='') {
				//By pass full tag like img
				if (substr($tag, -2)=='/>') return false;
				if (in_array(SmartTrim::getTag($tag), array('script','style'))) return true;
				if (preg_match('/display\s*:\s*none/', $tag)) return true;
				if ($hiddenClasses && preg_match('/class\s*=[\s"\']*('.$hiddenClasses.')[\s"\']*/', $tag)) return true;
			}
	
			function getCloseTag ($arr, $openidx) {
				$tag = trim($arr[$openidx]);
				if(!$openTag = SmartTrim::getTag($tag)) return 0;
	
				$endTag = "</$openTag>";
				$endidx = $openidx+1;
				$i=1;
				while ($endidx<count($arr)) {
					if (trim($arr[$endidx]) == $endTag) $i--;
					if (SmartTrim::getTag($arr[$endidx])==$openTag) $i++;
					if ($i == 0) return $endidx;
					$endidx++;
				}
				return 0;
			}
	
			function getTag ($tag) {
				if (preg_match ('/\A<([^\/>]*)\/>\Z/', trim($tag), $matches)) return ''; //full tag
				if (preg_match ('/\A<([^ \/>]*)([^>]*)>\Z/', trim($tag), $matches)) {
					//echo "[".strtolower($matches[1])."]";
					return strtolower($matches[1]);
				}
				//if (preg_match ('/<([^ \/>]*)([^\/>]*)>/', trim($tag), $matches)) return strtolower($matches[1]);
				return '';
			}
	
			function toString ($arr, $len) {
				$i = 0;
				$stack = new JAStack();
	
				$length = 0;
				while ($i<count($arr)) {
					$tag = trim($arr[$i++]);
					if ($tag == '') continue;
					if (SmartTrim::isCloseTag ($tag)){
						if ($ltag = $stack->getLast()){
							if ('</'.SmartTrim::getTag($ltag).'>' == $tag) $stack->pop();
							else $stack->push($tag);
						}
					} else if (SmartTrim::isOpenTag ($tag)) {
						$stack->push ($tag);
					} else if (SmartTrim::isFullTag ($tag)) {
						//echo "[TAG: $tag, $length, $len]\n";
						if ($length < $len)
						$stack->push ($tag);
					} else {
						$length += strlen ($tag);
						$stack->push ($tag);
					}
				}
	
				return $stack->toString();
			}
	
			function isOpenTag ($tag) {
				if (preg_match ('/\A<([^\/>]+)\/>\Z/', trim($tag), $matches)) return false; //full tag
				if (preg_match ('/\A<([^ \/>]+)([^>]*)>\Z/', trim($tag), $matches)) return true;
				return false;
			}
	
			function isFullTag ($tag) {
				//echo "[Check full: $tag]\n";
				if (preg_match ('/\A<([^\/>]*)\/>\Z/', trim($tag), $matches)) return true; //full tag
				return false;
			}
	
			function isCloseTag ($tag) {
				if (preg_match ('/<\/(.*)>/', $tag)) return true;
				return false;
			}
		}
	
		class JAStack {
			var $_arr = null;
			function JAStack() {
				$this->_arr = array();
			}
	
			function push ($item) {
				$this->_arr[count($this->_arr)] = $item;
			}
			function pop () {
				if (!$c = count($this->_arr)) return null;
				$ret = $this->_arr[$c-1];
				unset ($this->_arr[$c-1]);
				return $ret;
			}
			function getLast() {
				if (!$c = count($this->_arr)) return null;
				return $this->_arr[$c-1];
			}
			function toString() {
				$output = '';
				foreach ($this->_arr as $item) {
					$output .= $item."\n";
				}
				return $output;
			}
		}
	}
}