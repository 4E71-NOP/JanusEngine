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

var dbgAnimDoc = 0;

// TODO 20261226 : Verify if it can be useful anymore. Maybe for menu accordeon type ... 

function ADDA_div_init ( Objnom , Bouton , iconep0 , iconep1 , position, frequence , duree , hauteurdiv ) {
	var Obj = elm.Gebi( Objnom );
	var Btn = elm.Gebi( Bouton );
	Obj.MWM_Sens = position;
	Obj.MWM_AnimationEnCoursExpansion = 0;
	Obj.MWM_AnimationEnCoursRetractation = 0;
	Obj.MWM_Progression = position;
	Obj.MWM_AnimEnCours = 0;
	Obj.MWM_frequence = frequence;
	Obj.MWM_duree = duree;
	Obj.MWM_hauteur = hauteurdiv;
	Obj.MWM_BoutonId = Bouton;
	Btn.MWM_p0 = iconep0;
	Btn.MWM_p1 = iconep1;
}

function animation_document_div_accordeon ( Div ) {
	var Obj = elm.Gebi( Div );
	var Btn = elm.Gebi ( Obj.MWM_BoutonId );
	switch ( Obj.MWM_Sens ) {
		case 0 :
			Btn.src = Btn.MWM_p1;
			Obj.MWM_Sens = 1;
			ADDA_animation ( Obj.id );
		break;
		case 1 :
			Btn.src = Btn.MWM_p0;
			Obj.MWM_Sens = 0;
			ADDA_animation ( Obj.id );
		break;
	}
}

function ADDA_animation ( Obj ) {
	Obj = elm.Gebi( Obj );
	var Interval = Math.floor((Obj.MWM_duree*1000)/Obj.MWM_frequence );
	var FacteurProgression = 1/Obj.MWM_frequence;
	switch ( Obj.MWM_Sens ) {
	case 0:
		clearTimeout( Obj.MWM_AnimationEnCoursExpansion );
		if ( Obj.MWM_Progression > 0 ) {
			Obj.MWM_Progression	= Obj.MWM_Progression - FacteurProgression;
			Obj.MWM_AnimationEnCoursRetractation = setTimeout( 'ADDA_animation ( \'' + Obj.id + '\' );',  Interval );
		}
		else {
			clearTimeout( Obj.MWM_AnimationEnCoursRetractation );	
			Obj.MWM_Progression 	= 0;
			Obj.MWM_AnimEnCours 	= 0;
		}
	break;
	case 1:
		clearTimeout( Obj.MWM_AnimationEnCoursRetractation );
		if ( Obj.MWM_Progression < 1 ) {
			Obj.MWM_Progression	= Obj.MWM_Progression + FacteurProgression;
			Obj.MWM_AnimationEnCoursExpansion = setTimeout( 'ADDA_animation ( \'' + Obj.id + '\' );', Interval );
		}
		else {
			clearTimeout( Obj.MWM_AnimationEnCoursExpansion );	
			Obj.MWM_Progression 	= 1;
			Obj.MWM_AnimEnCours 	= 0;
		}
	break;
	}
	if ( Obj.MWM_Sens != 0 || Obj.MWM_Sens != 1 )  {
		var hauteur = Math.floor ( Math.sin ( ( Math.PI / 180 ) * ( 90 * Obj.MWM_Progression ) ) * Obj.MWM_hauteur ) ;
		Obj.style.height = hauteur + 'px';
	}

	var chaine = 'Obj.MWM_Sens = ' + Obj.MWM_Sens + '|' + 
	'Obj.MWM_AnimationEnCoursExpansion = ' + Obj.MWM_AnimationEnCoursExpansion + '|' + 
	'Obj.MWM_AnimationEnCoursRetractation = ' + Obj.MWM_AnimationEnCoursRetractation  + '|' + 
	'Obj.MWM_Progression = ' + Obj.MWM_Progression + '|' + 
	'Obj.MWM_AnimEnCours = ' + Obj.MWM_AnimEnCours + '|' + 
	'hauteur = ' + hauteur + '|' +
	'frequence  = ' + Obj.MWM_frequence +  '|' +
	'duree = ' + Obj.MWM_duree +  '|' +
	'd*1000/f  = ' + Interval +  '|'
	;
	l.Log[dbgAnimDoc](chaine);
}

