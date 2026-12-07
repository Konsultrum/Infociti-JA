<?php 
// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );
require_once (JPATH_SITE .DS.'modules'.DS.'mod_janews_vm'.DS.'helper.php');

$catorsec				= 	trim( $params->get( 'catorsec' ));
$catid 					= 	trim( $params->get( 'catid' ));
$showheadline 			= 	intval (trim( $params->get( 'showheadline', 0 )));
$cols					= 	intval (trim( $params->get( 'cols', 2 ) ));
$ordering					= 	trim( $params->get( 'ordering', 'created desc' ) );
$showcontentfrontpage = 	intval (trim( $params->get( 'showcontentfrontpage', 1 ) ));
$mainframe =& JFactory::getApplication('site');

// If the template has a css override use it
JHTML::stylesheet('', modJANewsHelperVM::getFile('ja.news.css','modules/mod_janews_vm/ja.news/','templates/'.$mainframe->getTemplate().'/css/'));

if ($cols > 0) {
	if( file_exists(dirname(__FILE__).'/../../components/com_virtuemart/virtuemart_parser.php' )) {
		require_once( dirname(__FILE__).'/../../components/com_virtuemart/virtuemart_parser.php' );
	} else {
		require_once( dirname(__FILE__).'/../components/com_virtuemart/virtuemart_parser.php' );
	}
	require_once ( CLASSPATH. 'ps_product.php');
	require_once( CLASSPATH . 'imageTools.class.php');
			
	if ($catid) {
    	$catids = preg_split('/[\n,]|<br \/>/', $catid);
	}else {
		$catids = modJANewsHelperVM::getAllCatIds();
	}
	
  	$introitems = 	intval (trim( $params->get( 'introitems', 1 ) ));
  	$linkitems 	= 	intval (trim( $params->get( 'linkitems', 0 ) ));
	//Get data
	$contents = $themes = array();
	for ($i = 0; $i < count($catids); $i ++) {
	  $temp = split(':',$catids[$i]);
	  if(isset($temp[0])) $catid = $temp[0];
	  if($catid) {
  	  $rows = modJANewsHelperVM::getList($catid, $linkitems + $introitems, $ordering, $showcontentfrontpage);
  	  
  	  if(count($rows)) {
        $contents[] = $rows;
        $themes[] = isset($temp[1])? $temp[1]:'';
      }
    }
  }
//print_r($catids);

	$path = JModuleHelper::getLayoutPath('mod_janews_vm', 'blog');
	if (file_exists($path)) {
		require($path);
	}
}
?>