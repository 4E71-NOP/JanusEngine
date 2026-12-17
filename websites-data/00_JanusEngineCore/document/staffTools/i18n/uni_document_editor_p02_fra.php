<?php
// @JanusEngine:license-start
// --------------------------------------------------------------------------------------------
// Janus Engine 
//
// This file file is part of the Janus-Engine project.
// @see       : https://github.com/4E71-NOP/JanusEngine
//
// @license   : Creative Commons licence CC-by-nc-sa (https://creativecommons.org/licenses/by-nc-sa/4.0/)
// @author    : Faust MARIA DE AREVALO (original founder) <faust@rootwave.com>
// @copyright : 2005 - ∞ Faust MARIA DE AREVALO
//
// @note      : This program is distributed in the hope that it will be useful - WITHOUT ANY WARRANTY; 
//              without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
//
// Check README.md for more details
// --------------------------------------------------------------------------------------------
// @JanusEngine:license-end

$bts->I18nTransObj->apply(
	array(
		"type" => "array",
		"fra" => array(
			"invite1"		=> "Cette partie va vous permettre de gérer les documents.",
			"invite2"		=> "Cette partie va vous permettre de créer un document.",
			"tabTxt1"		=> "Document",
			
			"t1l1c1"		=>	"ID",
			"t1l2c1"		=>	"Nom",
			"t1l3c1"		=>	"Type",
			"t1l4c1"		=>	"Modifiable par un autre site",
		
			"t1l5c1"		=>	"Information",
			"t1l5c2"		=>	"Attention. Le fichier remplacera le contenu actuel dans la BDD.",
			"t1l6c1"		=>	"Fichier",
		    "t1l7c1"		=>	"Contenu actuel",
		    
			"type0"			=>	"HTML",
			"type1"			=>	"PHP",
			"type2"			=>	"Mixé",
            
			"goModif"		=>	"Modifier le contenu de ce document.",
		),
	)
);
?>