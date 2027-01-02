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

// Theme managment

// TODO 20261226 : Find out if this is stil usefull.
function gradientUpdate(Groupe, ColDeb, ColMil, ColFin, NbrCellules) {
	let tab = {}

	tab.RedStart = sf.H2d(ColDeb[0] + ColDeb[1]);
	tab.GreenStart = sf.H2d(ColDeb[2] + ColDeb[3]);
	tab.BlueStart = sf.H2d(ColDeb[4] + ColDeb[5]);

	tab.RedMiddle = sf.H2d(ColMil[0] + ColMil[1]);
	tab.GreenMiddle = sf.H2d(ColMil[2] + ColMil[3]);
	tab.BlueMiddle = sf.H2d(ColMil[4] + ColMil[5]);

	tab.RedEnd = sf.H2d(ColFin[0] + ColFin[1]);
	tab.GreenEnd = sf.H2d(ColFin[2] + ColFin[3]);
	tab.BlueEnd = sf.H2d(ColFin[4] + ColFin[5]);

	for (valtab in tab) { if (isNaN(tab[valtab])) { tab[valtab] = '00'; } }

	var RedCoefA = (tab.RedMiddle - tab.RedStart) / (Math.floor(NbrCellules / 2));
	var GreenCoefA = (tab.GreenMiddle - tab.GreenStart) / (Math.floor(NbrCellules / 2));
	var BlueCoefA = (tab.BlueMiddle - tab.BlueStart) / (Math.floor(NbrCellules / 2));

	var RedCoefB = (tab.RedEnd - tab.RedMiddle) / (Math.floor(NbrCellules / 2));
	var GreenCoefB = (tab.GreenEnd - tab.GreenMiddle) / (Math.floor(NbrCellules / 2));
	var BlueCoefB = (tab.BlueEnd - tab.BlueMiddle) / (Math.floor(NbrCellules / 2));

	var Dividx = 1;
	for (var x = 1; x <= Math.floor(NbrCellules / 2); x++) {
		let RedX = tab.RedStart + (RedCoefA * x);
		let GreenX = tab.GreenStart + (GreenCoefA * x);
		let BlueX = tab.BlueStart + (BlueCoefA * x);
		elm.Gebi(Groupe + Dividx).style.backgroundColor = '#' + sf.D2h(parseInt(RedX)) + sf.D2h(parseInt(GreenX)) + sf.D2h(parseInt(BlueX));
		Dividx++;
	}

	for (var x = 1; x <= Math.floor(NbrCellules / 2); x++) {
		let RedX = tab.RedMiddle + (RedCoefB * x);
		let GreenX = tab.GreenMiddle + (GreenCoefB * x);
		let BlueX = tab.BlueMiddle + (BlueCoefB * x);
		elm.Gebi(Groupe + Dividx).style.backgroundColor = '#' + sf.D2h(parseInt(RedX)) + sf.D2h(parseInt(GreenX)) + sf.D2h(parseInt(BlueX));
		Dividx++;
	}
}
// TODO 20261226 : Translate variable names in english 

function ThemeGradientMgmt() {
	let Deb = '000000';
	let Mil = '000000';
	let Fin = '000000';

	if (document.themeForm.TM_gradient_color_start) {
		Deb = document.themeForm.TM_gradient_color_start.value.replace('#', '');
	}
	if (document.themeForm.TM_gradient_color_middle) {
		Mil = document.themeForm.TM_gradient_color_middle.value.replace('#', '');
	}

	if (document.themeForm.TM_gradient_color_end) {
		Fin = document.themeForm.TM_gradient_color_end.value.replace('#', '');
	}
	
	gradientUpdate('gfx_gradient_', Deb, Mil, Fin, 30);
}

