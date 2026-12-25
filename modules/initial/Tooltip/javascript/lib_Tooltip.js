// @JanusEngine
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

class ToolTip {
	constructor() {
		this.dbgToolTip = 0;

		this.cfg = {
			'DivExt': '',
			'DivContent': '',
			'PosX': 0,
			'PosY': 0,
			'maxWidth': 0,
			'maxHeight': 0,
			'mouseOffsetX': 32,
			'mouseOffsetY': 32,
			'FirstTime': 1,
			'DivState': 0,
			'animLength': 0.5,			// second
			'animHertz': 80,			// Hz
			'zIndex': 10000,
			'Debug': this.dbgToolTip,
		};
	}

	/**
	 * Initialize the tooltip
	 */
	InitToolTip(CalqueExt, CalqueCont) {
		this.cfg.DivContent = CalqueCont;
		this.cfg.DivExt = elm.Gebi(CalqueExt);
		this.cfg.step = (1 / (this.cfg.animLength * this.cfg.animHertz));

		var dc = this.cfg.DivExt;
		dc.Anim_Direction = 0;
		dc.Anim_Progress = 0;
		dc.Anim_Current = 0;
		dc.Anim_CurrentOut = 0;
		dc.Anim_CurrentIn = 0;
		dc.style.visibility = 'visible';
		dc.style.display = 'none';
		dc.style.zIndex = this.cfg.zIndex;

		// Avoid error
		if (typeof TooltipConfig.default == 'undefined') {
			TooltipConfig.default = { 'State': 1, 'X': '256', 'Y': '128' };
		}
	}

	/**
	 * Manage the tootip display<br>
	 * 
	 * <br>
	 * The div DOM object will recieve several variables.<br>
	 * - Anim_Direction represent the direction. 0 is fade out. 1 is fade in<br>
	 * - Anim_Progress is the current animation progress (between 0 & 1)<br>
	 * - Anim_Current is used to check if something is already proceeding.<br>
	 * - Anim_CurrentIn is the place where setTimeout will register fade in animation.<br>
	 * - Anim_CurrentOut is the place where setTimeout will register fade out animation.<br>
	 * <br>
	 * 
	 */
	ToolTip(msg, profile = 'default') {
		let Obj = elm.Gebi(this.cfg.DivContent);
		let dc = this.cfg.DivExt;

		if (typeof TooltipConfig != 'undefined' && typeof TooltipConfig[profile] != 'undefined') {
			this.cfg.maxWidth = Number(TooltipConfig[profile].X);
			this.cfg.maxHeight = Number(TooltipConfig[profile].Y);
			dc.style.maxWidth = this.cfg.maxWidth + 'px';
			dc.style.maxHeight = this.cfg.maxHeight + 'px';
		}

		if (this.cfg.FirstTime == 1) {
			// For some browsers we must clean the place. 
			switch (de.cliEnv.browser.agent) {
				case 'Firefox': while (Obj.childNodes.length >= 1) { Obj.removeChild(Obj.firstChild); } break;
			}
			this.cfg.FirstTime = 0;
		}

		if (!msg) {
			this.cfg.DivState = 0;
			dc.Anim_Direction = 0;
			if (dc.Anim_Current == 0) {
				dc.Anim_Current = 1;
				l.Log[this.dbgToolTip]('ToolTip : dc.id:' + dc.id + '; dc.Anim_Direction:' + dc.Anim_Direction);
				this.ManageAnimation(dc.id);
			}
		} else {
			this.cfg.DivState = 1;
			dc.Anim_Direction = 1;
			Obj.innerHTML = msg;
			if (dc.Anim_Current == 0) {
				dc.Anim_Current = 1;
				l.Log[this.dbgToolTip]('ToolTip : dc.id:' + dc.id + '; dc.Anim_Direction:' + dc.Anim_Direction);
				this.ManageAnimation(dc.id);
			}
		}
	}


	/**
	 * Move the tooltip div.
	 * Is called by the MouseManagement class.
	 */
	MouseEvent(e) {
		let c = this.cfg;		
		let windowX = window.innerWidth + window.scrollX;
		let windowY = window.innerHeight + window.scrollY;

		if (c.DivState == 1) {
			c.PosX = m.mouseData.PosX + c.mouseOffsetX + c.maxWidth;
			c.PosY = m.mouseData.PosY + c.mouseOffsetY + c.maxHeight;


			if (c.PosX > windowX) { c.PosX = m.mouseData.PosX - c.maxWidth - c.mouseOffsetX; }
			else { c.PosX = m.mouseData.PosX + c.mouseOffsetX; }
			if (c.PosY > windowY) { c.PosY = m.mouseData.PosY - c.maxHeight - c.mouseOffsetY; }
			else { c.PosY = m.mouseData.PosY + c.mouseOffsetY; }

			c.DivExt.style.left = c.PosX + 'px';
			c.DivExt.style.top = c.PosY + 'px';
		}
		l.Log[this.dbgToolTip](
			+ "MouseEvent : " 
			+ "; windowX=" + windowX + "=>"  
			+ "; (m.mouseData.PosX=" + m.mouseData.PosX
			+ " c.mouseOffsetX=" + c.mouseOffsetX
			+ "; c.maxWidth=" + c.maxWidth
			+ ") = " + (m.mouseData.PosX + c.mouseOffsetX + c.maxWidth)
				
			+ "; windowY=" + windowY + "=>"  
			+ "; (m.mouseData.PosY=" + m.mouseData.PosY
			+ " c.mouseOffsetX=" + c.mouseOffsetY
			+ "; c.maxHeight=" + c.maxHeight
			+ ") = " + (m.mouseData.PosY + c.mouseOffsetY + c.maxHeight)
			
			+ "; window.scrollX=" + window.scrollX 
			+ "; window.scrollY=" + window.scrollY
			 
			+ "; c.PosX=" + c.PosX 
			+ "; c.PosY=" + c.PosY
			
		);
	}

	/**
	 * Manage fading animation manually. CSS animation always had some trouble.
	 */
	ManageAnimation(objId) {
		let Obj = elm.Gebi(objId);
		let ds = Obj.style;

		l.Log[this.dbgToolTip]('ManageAnimation '
			+ 'objId:' + Obj.id
			+ '; Anim_Direction:' + Obj.Anim_Direction
			+ '; Anim_Progress:' + Obj.Anim_Progress
		);
		ds.zIndex = this.cfg.zIndex;

		//		l.Log[this.dbgToolTip]('ManageAnimation(' + objId + ') fired');

		// 0 Direction 0, progress inside boundaries
		// 1 Direction 0, progress outside boundaries
		// 2 Direction 1, progress inside boundaries
		// 3 Direction 1, progress outside boundaries
		let scoreAnim = (Obj.Anim_Direction * 2) + ((Obj.Anim_Progress >= 0 && Obj.Anim_Progress <= 1) ? 0 : 1);

		switch (scoreAnim) {
			case 0:
				clearTimeout(Obj.Anim_CurrentIn);
				Obj.Anim_Progress = Obj.Anim_Progress - this.cfg.step;
				Obj.Anim_CurrentOut = setTimeout('t.ManageAnimation (\'' + objId + '\');', Math.floor(1000 / this.cfg.animHertz));
				this.cfg.DivState = 1;
				l.Log[this.dbgToolTip]('ManageAnimation : case 0 : ' + Obj.Anim_Progress + '; time:' + Math.floor(1000 / this.cfg.animHertz));
				break;

			case 1:
				clearTimeout(Obj.Anim_CurrentOut);
				ds.left = '0px';
				ds.top = '0px';
				ds.zIndex = -1;
				ds.visibility = 'hidden';
				ds.display = 'none';
				Obj.Anim_Progress = 0;
				Obj.Anim_Current = 0;
				this.cfg.DivState = 0;
				l.Log[this.dbgToolTip]('ManageAnimation : case 1 : ' + Obj.Anim_Progress);
				break;

			case 2:
				clearTimeout(Obj.Anim_CurrentOut);
				Obj.Anim_Progress = Obj.Anim_Progress + this.cfg.step;
				Obj.Anim_CurrentIn = setTimeout('t.ManageAnimation (\'' + objId + '\');', Math.floor(1000 / this.cfg.animHertz));
				this.cfg.DivState = 1;
				l.Log[this.dbgToolTip]('ManageAnimation : case 2 : ' + Obj.Anim_Progress);
				break;

			case 3:
				clearTimeout(Obj.Anim_CurrentIn);
				ds.visibility = 'visible';
				ds.display = 'block';
				Obj.Anim_Progress = 1;
				Obj.Anim_Current = 0;
				this.cfg.DivState = 0;
				l.Log[this.dbgToolTip]('ManageAnimation : case 3 : ' + Obj.Anim_Progress);
				break;
		}

		this.FadeTransparent(objId);
		this.MouseEvent();		//Move the div.

	}

	/**
	 * Obviously fadind to transparent.
	 */
	FadeTransparent(objId) {
		let Obj = elm.Gebi(objId);
		let ds = Obj.style;
		let ProgressionSin = Math.sin(Math.PI * Obj.Anim_Progress / 2);

		ds.opacity = ProgressionSin;
		ds.visibility = 'visible';
		ds.display = 'block';
	}

}

