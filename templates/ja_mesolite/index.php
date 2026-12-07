<?php
/**
 * @copyright	Copyright (C) 2005 - 2007 Open Source Matters. All rights reserved.
 * @license		GNU/GPL, see LICENSE.php
 * Joomla! is free software. This version may have been modified pursuant
 * to the GNU General Public License, and as distributed it includes or
 * is derivative of works licensed under the GNU General Public License or
 * other free or open source software licenses.
 * See COPYRIGHT.php for copyright notices and details.
 */

// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

include_once (dirname(__FILE__).DS.'ja_vars_1.5.php');

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $this->language; ?>" lang="<?php echo $this->language; ?>">

<head>
<jdoc:include type="head" />
<?php JHTML::_('behavior.mootools'); ?>

<link rel="stylesheet" href="<?php echo $tmpTools->baseurl(); ?>templates/system/css/system.css" type="text/css" />
<link rel="stylesheet" href="<?php echo $tmpTools->baseurl(); ?>templates/system/css/general.css" type="text/css" />
<link rel="stylesheet" href="<?php echo $tmpTools->templateurl(); ?>/css/template.css" type="text/css" />
<link rel="stylesheet" href="<?php echo $tmpTools->templateurl(); ?>/css/typo.css" type="text/css" />
<link rel="stylesheet" href="<?php echo $tmpTools->templateurl(); ?>/css/ja.vm.css" type="text/css" />

<script language="javascript" type="text/javascript">
	var siteurl = '<?php echo $tmpTools->baseurl();?>';
	var tmplurl = '<?php echo $tmpTools->templateurl();?>';
</script>

<script language="javascript" type="text/javascript" src="<?php echo $tmpTools->templateurl(); ?>/js/ja.script.js"></script>
<!-- js for dragdrop -->

<!-- Menu head -->
<?php $jamenu->genMenuHead(); ?>

<link href="<?php echo $tmpTools->templateurl(); ?>/css/colors/<?php echo $tmpTools->getParam(JA_TOOL_COLOR); ?>.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $tmpTools->templateurl(); ?>/css/themes/<?php echo $tmpTools->getParam(JA_TOOL_BODY); ?>.css" rel="stylesheet" type="text/css" />

<!--[if lte IE 6]>
<style type="text/css">
.clearfix {height: 1%;}
img {border: none;}
</style>
<![endif]-->

<!--[if gte IE 7.0]>
<style type="text/css">
.clearfix {display: inline-block;}
</style>
<![endif]-->

<?php if ($tmpTools->isIE6()) { ?>
<!--[if lte IE 6]>
<link href="<?php echo $tmpTools->templateurl(); ?>/css/ie6.php" rel="stylesheet" type="text/css" />
<link href="<?php echo $tmpTools->templateurl(); ?>/css/colors/<?php echo $tmpTools->getParam(JA_TOOL_COLOR); ?>-ie6.php" rel="stylesheet" type="text/css" />
<script type="text/javascript">
window.addEvent ('load', makeTransBG);
function makeTransBG() {
makeTransBg($$('img'));
}
</script>
<![endif]-->
<?php } ?>
</head>

<body id="bd" class="<?php echo $tmpTools->getParam(JA_TOOL_LAYOUT);?> <?php echo $tmpTools->getParam(JA_TOOL_SCREEN);?> fs<?php echo $tmpTools->getParam(JA_TOOL_FONT);?>" >
<a name="Top" id="Top"></a>
<ul class="accessibility">
	<li><a href="<?php echo $tmpTools->getCurrentURL();?>#ja-content" title="<?php echo JText::_("Skip to content");?>"><?php echo JText::_("Skip to content");?></a></li>
	<li><a href="<?php echo $tmpTools->getCurrentURL();?>#ja-mainnav" title="<?php echo JText::_("Skip to main navigation");?>"><?php echo JText::_("Skip to main navigation");?></a></li>
	<li><a href="<?php echo $tmpTools->getCurrentURL();?>#ja-col1" title="<?php echo JText::_("Skip to 1st column");?>"><?php echo JText::_("Skip to 1st column");?></a></li>
	<li><a href="<?php echo $tmpTools->getCurrentURL();?>#ja-col2" title="<?php echo JText::_("Skip to 2nd column");?>"><?php echo JText::_("Skip to 2nd column");?></a></li>
</ul>

<div id="ja-wrapper">
<div id="ja-wrapper-inner" class="clearfix">

<!-- BEGIN: HEADER -->
<div id="ja-headerwrap">
<div id="ja-header" class="clearfix">

	<?php 
		$siteName = $tmpTools->sitename(); 
		if ($tmpTools->getParam('logoType')=='image') { ?>
		<h1 class="logo">
			<a href="index.php" title="<?php echo $siteName; ?>"><span><?php echo $siteName; ?></span></a>
		</h1>
	<?php } else { 
		$logoText = (trim($tmpTools->getParam('logoText'))=='') ? $config->sitename : $tmpTools->getParam('logoText');
		$sloganText = (trim($tmpTools->getParam('sloganText'))=='') ? JText::_('SITE SLOGAN') : $tmpTools->getParam('sloganText');	?>
		<h1 class="logo-text">
			<a href="index.php" title="<?php echo $siteName; ?>"><span><?php echo $logoText; ?></span></a>	
		</h1>
		<p class="site-slogan"><?php echo $sloganText;?></p>
	<?php } ?>

	<?php if ($this->countModules('top')) { ?>
	<div id="ja-vmcurrency">
		<jdoc:include type="modules" name="top" style="xhtml" />
	</div>
	<?php } ?>
	
	<?php if ($this->countModules('vm-cart')) { ?>
	<div id="ja-vmcart">
		<jdoc:include type="modules" name="vm-cart" style="xhtml" />
	</div>
	<?php } ?>

</div>
</div>
<!-- END: HEADER -->

<!-- BEGIN: MAIN NAVIGATION -->
<div id="ja-mainnavwrap">

	<?php if ($this->countModules('user4')) { ?>
	<div id="ja-search">
		<jdoc:include type="modules" name="user4" style="raw" />
	</div>
	<?php } ?>

	<div id="ja-mainnav">
		<?php $jamenu->genMenu (0); ?>
	</div>

</div>
<!-- END: MAIN NAVIGATION -->

<div id="ja-containerwrap<?php echo $divid; ?>">
<div id="ja-container" class="clearfix">

	<!-- BEGIN: CONTENT -->
	<div id="ja-mainbody" class="clearfix">

		<jdoc:include type="message" />
		
		<?php if($this->countModules('slideshow')) : ?>		
		<!-- BEGIN: SLIDESHOW -->
		<div id="ja-topsl1">
			<jdoc:include type="modules" name="slideshow" style="raw" />
		</div>
		<!-- END: SLIDESHOW -->
		<?php endif; ?>
		
		<?php if($this->countModules('vm-lp')) : ?>		
		<!-- BEGIN: LATEST PRODUCTS -->
		<div id="ja-topsl2">
			<jdoc:include type="modules" name="vm-lp" style="xhtml" />
		</div>
		<!-- END: LATEST PRODUCTS -->
		<?php endif; ?>
		
		<?php if($this->countModules('vm-fp')) : ?>		
		<!-- BEGIN: FEATURE PRODUCTS -->
		<div id="ja-topsl3">
			<jdoc:include type="modules" name="vm-fp" style="xhtml" />
		</div>
		<!-- END: FEATURE PRODUCTS -->
		<?php endif; ?>
		
		<?php if(!$tmpTools->isFrontPage()) : ?>
		<div id="ja-pathway">
			<strong>You are here:</strong><jdoc:include type="module" name="breadcrumbs" />
		</div>
		<?php endif ; ?>
		
    	<?php if(!$tmpTools->isFrontPage()) : ?>
		<div id="ja-content" class="clearfix">
			<jdoc:include type="component" />
		</div>
		<?php endif; ?>

		<?php if($this->countModules('banner')) : ?>
		<!-- BEGIN: BANNER -->
		<div id="ja-banner">
			<jdoc:include type="modules" name="banner" />
		</div>
		<!-- END: BANNER -->
		<?php endif; ?>
		
	  <!-- BEGIN: JAZIN -->
    <div id="jazin-fp">
    	<jdoc:include type="modules" name="ja-news" style="raw" />
    </div>
    <!-- END: JAZIN -->
		
		<?php
		$spotlight = array ('user1','user2','user5');
		$botsl = $tmpTools->calSpotlight ($spotlight,99.5,50,'right');
		if( $botsl ) {
		?>
		<!-- BEGIN: BOTTOM SPOTLIGHT -->
		<div id="ja-botsl" class="clearfix">
		
		  <?php if( $this->countModules('user1') ) {?>
		  <div class="ja-box<?php echo $botsl['user1']['class']; ?>" style="width: <?php echo $botsl['user1']['width']; ?>;">
				<jdoc:include type="modules" name="user1" style="xhtml" />
		  </div>
		  <?php } ?>
		  
		  <?php if( $this->countModules('user2') ) {?>
		  <div class="ja-box<?php echo $botsl['user2']['class']; ?>" style="width: <?php echo $botsl['user2']['width']; ?>;">
				<jdoc:include type="modules" name="user2" style="xhtml" />
		  </div>
		  <?php } ?>
		  
		  <?php if( $this->countModules('user5') ) {?>
		  <div class="ja-box<?php echo $botsl['user5']['class']; ?>" style="width: <?php echo $botsl['user5']['width']; ?>;">
				<jdoc:include type="modules" name="user5" style="xhtml" />
		  </div>
		  <?php } ?>
		
		</div>
		<!-- END: BOTTOM SPOTLIGHT -->
		<?php } ?>

	</div>
	<!-- END: CONTENT -->

	<?php if ($ja_col) { ?>
	<!-- BEGIN: COLUMN -->
	<div id="ja-col">
		<jdoc:include type="modules" name="left" style="xhtml" />
		<jdoc:include type="modules" name="right" style="xhtml" />
	</div><br />
	<!-- END: COLUMN -->
	<?php } ?>

</div></div>

<!-- BEGIN: FOOTER -->
<div id="ja-footerwrap">
<div id="ja-footer" class="clearfix">

	<div class="sublogo">
		<a href="index.php" title="<?php echo $siteName; ?>"><span><?php echo $siteName; ?></span></a>
	</div>

	<div class="copyright">
		<jdoc:include type="modules" name="user3" />
		<jdoc:include type="modules" name="footer" />
	</div>
	
	<div class="foot-rss">
		<jdoc:include type="modules" name="syndicate" />
	</div>

</div>
</div>
<!-- END: FOOTER -->

</div>
</div>

<jdoc:include type="modules" name="debug" />
<script type="text/javascript">
	addSpanToTitle();
</script>

</body>

</html>
