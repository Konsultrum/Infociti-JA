		<?php global $sess;		
		
		$cls_sufix = trim($params->get('blog_theme',''));
		if($cls_sufix) $cls_sufix = '-'.$cls_sufix;?>

		<div class="jazin-boxwrap jazin-theme<?php echo $cls_sufix;?>">
			<div class="jazin-box">
				<div class="jazin-section clearfix">
					<a href="<?php $sess->purl(URL."index.php?option=com_virtuemart&amp;page=shop.browse&amp;category_id=".$rows[0]->category_id);?>" title="<?php echo trim(strip_tags($rows[0]->category_description));?>">
						<span><?php echo $rows[0]->category_name;?></span>
					</a>
				</div>

		<?php $i = 0;
		while($i < $introitems && $i<count($rows)) {
			$row = $rows[$i];//Show the latest news
			$row->product_s_desc = trim($row->product_s_desc);

			$row->product_s_desc1 = strip_tags($row->product_s_desc);
			if ($maxchars && strlen ($row->product_s_desc) > $maxchars) {
				$row->product_s_desc1 = substr ($row->product_s_desc1, 0, $maxchars) . "...";
			}
			?>

				<div class="jazin-content clearfix">
					<h4 class="jazin-title"><a href="<?php $sess->purl(URL."index.php?option=com_virtuemart&amp;category_id=$row->category_id&amp;page=shop.product_details&amp;flypage=flypage.tpl&amp;product_id=".$row->product_id);?>" title="<?php echo strip_tags($row->product_name);?>"><?php echo $row->product_name;?></a></h4>
					<?php						
						$imgNameResize = vmImageTools::getresizedfilename( $row->product_thumb_image, 'product', '', $img_w, $img_h );
						vmImageTools::resizeImage(IMAGEPATH.'product/'.$row->product_thumb_image, $imgNameResize, $img_w, $img_h);
					?>
					<!--Print the product image or the "no image available" image-->
					<?php echo ps_product::image_tag( $row->product_thumb_image, "alt=\"".$row->product_name."\" align=\"left\"", 1, 'product', $img_w, $img_h); ?>
					<p><?php echo $row->product_s_desc1;?></p>				
					<?php if ($showreadmore) : ?>
					<a href="<?php $sess->purl(URL."index.php?option=com_virtuemart&amp;category_id=$row->category_id&amp;page=shop.product_details&amp;flypage=flypage.tpl&amp;product_id=".$row->product_id); ?>" class="readon" title="<?php echo JText::sprintf('Read more...');?>"><?php echo JText::sprintf('Read more...');?></a>
					<?php endif; ?>
				</div>

			<?php $i++;
		}
		
		if (count ($rows) > $i) {
			echo "<strong class=\"jazin-more\">".JText::_("More:")."</strong>\n";
			echo "<ul class=\"jazin-links\">\n";
  		
  		while (count ($rows) > $i) {
  			$row = $rows[$i];
  			$link   = JRoute::_(ContentHelperRoute::getArticleRoute($row->product_id, $row->category_id));
?>
			  		<li>
			  			<a title="<?php echo strip_tags($row->product_s_desc); ?>" href="<?php $sess->purl(URL."index.php?option=com_virtuemart&amp;category_id=$row->category_id&amp;page=shop.product_details&amp;flypage=flypage.tpl&amp;product_id=".$row->product_id); ?>">
			  			<?php echo $row->product_name; ?></a>
			  		</li>

  			<?php $i++;
  		}
  		echo "	</ul>\n";
		} ?>

			</div>
		</div>
