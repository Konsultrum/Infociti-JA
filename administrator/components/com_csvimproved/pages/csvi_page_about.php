<?php
/**
 * About page
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA
 *
 * @package CSVImproved
 * @author Roland Dalmulder
 * @link http://www.csvimproved.com
 * @copyright Copyright (C) 2006 - 2008 Roland Dalmulder
 * @version $Id: csvi_page_about.php 502 2008-10-19 06:10:34Z Roland $
 */
 
defined( '_VALID_MOS' ) or die( 'Direct Access to this location is not allowed.' );
?>
<div style="text-align: left;">
<form method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" name="adminForm" enctype="multipart/form-data">
<input type="hidden" name="task" value="import" />
<input type="hidden" name="option" value="com_csvimproved" />
</form>
<span style="font-weight: bold">Name: </span>CSV Improved<br />
<span style="font-weight: bold">Version: </span><?php echo $CsviLang->VERSION; ?><br />
<span style="font-weight: bold">Coded by: </span>RolandD<br />
<span style="font-weight: bold">Contact: </span>contact@csvimproved.com<br />
<span style="font-weight: bold">Support: </span><a href="http://www.csvimproved.com/" target="_blank">CSV Improved Homepage</a><br />
<span style="font-weight: bold">Credits: </span>Credits go to the VirtueMart team for bringing a wonderful program and writing the original CSV upload.<br />
<span style="font-weight: bold">Copyright: </span>2006 - 2008<br />
<span style="font-weight: bold">License: </span>Freeware, use at your own risk! No responsibility is taken for any data loss.<br />
</div>
