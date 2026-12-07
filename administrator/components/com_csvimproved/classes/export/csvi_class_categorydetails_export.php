<?php
/**
 * Category details export class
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
 * @subpackage Export
 * @author Roland Dalmulder
 * @link http://www.csvimproved.com
 * @copyright Copyright (C) 2006 - 2008 Roland Dalmulder
 * @version $Id: csvi_class_export.php 214 2008-04-23 13:03:44Z Suami $
 */

defined( '_VALID_MOS' ) or die( 'Direct Access to this location is not allowed.' );
 
/**
 * Processor for category details exports
 *
 * @package CSVImproved
 * @subpackage Export
 */
class CategoryDetailsExport extends CsviExport {
	
	/**
	 * Start initialising some standard settings
	 *
	 * @param &$csviregistry array Global register
	 */
	function __construct(&$csviregistry) {
		$this->ExportDetails($csviregistry);
	}
	
	/** 
	 * Category details export
	 *
	 * Exports category details to either csv or xml format
	 *
	 * @param &$csviregistry array Global register
	 **/
	function Start(&$csviregistry) {
		/* Set the identifier for the export filename */
		$this->type = 'TemplateFieldsExport';
		
		/* Open a DB connection */
		$db = $csviregistry->GetObject('database');
		
		/* Get the settings */
		$templates = new Templates($csviregistry);
		$templates->GetTemplate($csviregistry);
		
		/* Get the XML class */
		$this->GetXmlClass($csviregistry);
		
		/* See if the user wants column headers */
		if ($templates->export_type == 'xml') {
			$this->contents .= $this->xmlclass->HeaderText();
		}
		else {
			if ($templates->include_column_headers) {
				foreach ($this->required_fields as $column_header => $fieldname) {
					$this->contents .= $templates->text_enclosure.$column_header.$templates->text_enclosure.$templates->field_delimiter;
				}
				if ($templates->include_column_headers) $this->contents = substr($this->contents, 0 , -1);
				$this->contents .= chr(10);
			}
		}
		
		/* Get all categories */
		$query  = "SELECT category_name, category_child_id as cid, category_parent_id as pid
				FROM #__vm_category, #__vm_category_xref WHERE
				#__vm_category.category_id=#__vm_category_xref.category_child_id ";
		
		/* NOTE: Execute the query */
		$db->query( $query );
	
		$categories = array();
		/* Group all categories together according to their level */
		while( $db->next_record() ) {
			$categories[$db->f("pid")][$db->f("cid")] = strtolower($db->f("category_name"));
		}
		
		/* Execute the query */
		$q = "SELECT category_id, 
					category_description,
					category_thumb_image,
					category_full_image,
					category_publish,
					category_browsepage,
					products_per_row AS category_products_per_row,
					category_flypage,
					list_order AS category_list_order 
			FROM #__vm_category ";
		
		/* Add a limit if user wants us to */
		$q .= $this->ExportLimit($csviregistry);
		
		$db->query($q);
		while ($db->next_record()) {
			if ($templates->export_type == 'xml') $this->contents .= $this->xmlclass->NodeStart();
			foreach ($this->required_fields as $column_header => $fieldname) {
				switch ($fieldname) {
					case 'category_path':
						$csviregistry->SetVar('catid', $db->f('category_id'));
						$fieldvalue = $this->CreateCategoryPath($csviregistry);
						$this->AddExportField($fieldvalue, $templates, $fieldname, $column_header, true);
						break;
					default:
						$fieldvalue = $db->f($fieldname);
						/* Check if we have any content otherwise use the default value */
						if (strlen(trim($fieldvalue)) == 0) $fieldvalue = $this->default_values[$column_header];
						$this->AddExportField($fieldvalue, $templates, $fieldname, $column_header);
						break;
				}
			}
			if ($templates->export_type == 'xml') {
				$this->contents .= $this->xmlclass->NodeEnd().chr(13).chr(10);
			}
			else if (substr($this->contents, -1) == $templates->field_delimiter) {
				$this->contents = substr($this->contents, 0 , -1).chr(13).chr(10);
			}
			else $this->contents .= chr(13).chr(10);
		}
		$this->contents = trim($this->contents);
		if ($templates->export_type == 'xml') {
			$this->contents .= $this->xmlclass->FooterText();
		}
		$this->ExportCreateFile($csviregistry);
	}
}
?>
