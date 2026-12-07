<?php
// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die( 'Restricted access' );

class JElementJalist extends JElement
{
	/**
	* Element type
	*
	* @access	protected
	* @var		string
	*/
	var	$_name = 'Jalist';

	function fetchElement($name, $value, &$node, $control_name)
	{
		$options = array ();
		foreach ($node->children() as $option)
		{
			$val	= $option->attributes('value');
			$text	= $option->data();
			$options[] = JHTML::_('select.option', $val, JText::_($text));
		}

				
		$class = ( $node->attributes('class') ? 'class="'.$node->attributes('class').'"' : 'class="inputbox"' );
		$class .= " onchange=\"javascript: switchGroup(this)\"";
		$str = JHTML::_('select.genericlist',  $options, ''.$control_name.'['.$name.']', $class, 'value', 'text', $value, $control_name.$name);
		$str .= "<script type=\"text/javascript\" language=\"javascript\">
					function getElementsByGroup (group) {
					  if (!group) return;
					  var els=[];
					  $$(document.adminForm.elements).each(function(el){
						if (el.id.test(group+'-')) els.push(el);
					  });
					  
					  return els;
					}
					
					function switchGroup (selectcontrol) {
					  $$(selectcontrol.options).each(function (el) {
  						var groups = getElementsByGroup (el.value);
  						if (!groups) return;
  						groups.each(function(g){
  							g.disabled = el.selected?'':'disabled';
  						});
					  });
					}
					
					function getTR (el) {
					  el = $(el);
					  var p;
					  while ((p = el.getParent()) && p.tagName != 'TR') {el = p;}
					  
					  return p;
					}
					
					function disableall(){
					  var selectct = $('params".$name."');
					  switchGroup(selectct);					 
					}

					function jaInit () {
					   disableall();
					   document.adminForm.onsubmit = enableall;
					}

					function enableall(){
					  var selectct = $('params".$name."');
					  $$(selectct.options).each(function (el) {
  						var groups = getElementsByGroup (el.value);
  						if (!groups) return;
  						groups.each(function(g){
  							g.disabled = '';
  						});
					  });
					}

					window.addEvent('load', jaInit);
				</script>";
		return $str;
	}
}
?>
