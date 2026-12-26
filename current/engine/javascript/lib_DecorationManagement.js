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

//Decoration management functions

/**
 * @deprecated
 */
class DecorationManagement {
	constructor() {
		this.dbgCalcDeco = 0;
		this.decoLogSize = false;
		this.decoLogArray = {};
	}

	UpdateAllDecoModule(t) {
		for (let m in t) {
			this.UpdateSingleDecoModule(t[m]);
		}
		// Bare console log
		if (this.dbgCalcDeco) {
			console.log(this.decoLogArray);		
		}
	}

	UpdateSingleDecoModule(d) {
		var c = elm.Gebi(d.main.container)
		// Executed if initialization is needed
		if (d.main.container != "" & d.main.isInitialized != true) {
			d.main.parent = c.parentElement; // We want the size of the parent which is one level above the decoration container.
			// c.style.width = this.getContentWidth(d.main.parent)+"px";
			// c.style.height = this.getContentHeight(d.main.parent)+"px";

			switch (d.main.deco_type) {
				case '1div':
				case 'one_div':
				case 30:
					var dl = ['one_div'];
					break;
				case 'elegance':
				case 40:
					var dl = ['ex11', 'ex12', 'ex13', 'ex21', 'ex22', 'ex23', 'ex31', 'ex32', 'ex33'];
					break;
				case 'exquise':
				case 'exquisite':
				case 50:
					var dl = ['ex11', 'ex12', 'ex13', 'ex14', 'ex15', 'ex21', 'ex22', 'ex25', 'ex31', 'ex35', 'ex41', 'ex45', 'ex51', 'ex52', 'ex53', 'ex54', 'ex55'];
					break;
				case 'elysion':
				case 60:
					var dl = [
						'ex11', 'ex12', 'ex13', 'ex14', 'ex15', 'ex21', 'ex22', 'ex25', 'ex31', 'ex35', 'ex41', 'ex45', 'ex51', 'ex52', 'ex53', 'ex54', 'ex55',
						'in11', 'in12', 'in13', 'in14', 'in15', 'in21', 'in25', 'in31', 'in35', 'in41', 'in45', 'in51', 'in52', 'in53', 'in54', 'in55'
					];
					break;
			}
			for (var Div in dl) {
				if (d[dl[Div]].isEnabled === true) {
					d[dl[Div]].DivObj = elm.Gebi(d.main.module_name + '_' + dl[Div]);
				}
			}
			d.main.isInitialized = true
		}

		// Executed every window.OnResize event
		if (d.main.container != "") {
			d.main.ContainerSizeX = this.getContentWidth(c.parentElement);
			d.main.ContainerSizeY = this.getContentHeight(c.parentElement);
		}

		switch (d.main.deco_type) {
			case '1div':
			case 'one_div':
			case 30:
				this.UpdateDeco30(d);
				break;
			case 'elegance':
			case 40:
				this.UpdateDeco40(d);
				break;
			case 'exquise':
			case 'exquisite':
			case 50:
				this.UpdateDeco50(d);
				break;
/*			case 'elysion':
			case 60:
				this.UpdateDeco60(d);
				break;
*/		}
	}

	getContentWidth(elm) {
		let cs = getComputedStyle(elm);
		return (elm.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight));
//		console.log ('id=' + elm.id + '; clientWidth:' + elm.clientWidth + '; paddingLeft:' + cs.paddingLeft + '; paddingRight:' + cs.paddingRight);
	}
	getContentHeight(elm) {
		let cs = getComputedStyle(elm);
		return (elm.clientHeight - parseFloat(cs.paddingTop) - parseFloat(cs.paddingBottom));
//		console.log ('id=' + elm.id + '; clientHeight:' + elm.clientHeight + '; paddingTop:' + cs.paddingTop + '; paddingBottom:' + cs.paddingBottom);
	}

	/**
	 * 20261224 - Deprecated 
	 */
	UpdateDeco30(d) {
		l.Log[this.dbgCalcDeco]('UpdateDeco30 processing ' + d.main.container + ' for module ' + d.main.module_name);
		d.one_div.DimX = d.main.ContainerSizeX;
		d.one_div.DimY = d.main.ContainerSizeY;
		d.one_div.PosX = 0;
		d.one_div.PosY = 0;
		d.one_div.PosX2 = d.one_div.DimX - 128;
		d.one_div.PosY2 = d.one_div.DimY - 128;
		
		if (this.decoLogSize === true) {
			this.decoLogArray[d.main.container] = { 
				'containerSize': {'ContainerSizeX':d.main.ContainerSizeX,	'ContainerSizeY':d.main.ContainerSizeY },
				'one_div': { 'PosX':d.one_div.PosX,	'PosY':d.one_div.PosY,	'DimX':d.one_div.DimX,	'DimY':d.one_div.DimY,	'PosX2':d.one_div.PosX2,	'PosY2':d.one_div.PosY2, },
			} 
		}

		let dl = ['one_div'];
		this.setSizeAndPos(d, dl);
	}

	/**
	* 20261224 - Deprecated 
	*/
	UpdateDeco40(d) {
		l.Log[this.dbgCalcDeco]('UpdateDeco40 processing ' + d.main.container + ' for module ' + d.main.module_name);
		let Col1XMax = Math.max(Number(d.ex11.DimX), Number(d.ex21.DimX), Number(d.ex31.DimX));
		let Col3XMax = Math.max(Number(d.ex13.DimX), Number(d.ex23.DimX), Number(d.ex33.DimX));
		let Lin1YMax = Math.max(Number(d.ex11.DimY), Number(d.ex12.DimY), Number(d.ex13.DimY));
		let Lin3YMax = Math.max(Number(d.ex31.DimY), Number(d.ex32.DimY), Number(d.ex33.DimY));

		d.ex22.DimX = d.main.ContainerSizeX - Col1XMax - Col3XMax;
		d.ex22.DimY = d.main.ContainerSizeY - Lin1YMax - Lin3YMax;
		d.ex22.PosX = Col1XMax;
		d.ex22.PosY = Lin1YMax;
		d.ex22.PosX2 = Col1XMax + d.ex22.DimX;
		d.ex22.PosY2 = Lin1YMax + d.ex22.DimY;

		d.ex12.DimX = d.ex22.DimX;
		d.ex32.DimX = d.ex22.DimX;

		d.ex21.DimY = d.ex22.DimY;
		d.ex23.DimY = d.ex22.DimY;

		d.ex11.PosX = d.ex22.PosX - d.ex11.DimX; d.ex12.PosX = d.ex22.PosX; d.ex13.PosX = d.ex22.PosX2;
		d.ex21.PosX = d.ex22.PosX - d.ex21.DimX; d.ex23.PosX = d.ex22.PosX2;
		d.ex31.PosX = d.ex22.PosX - d.ex31.DimX; d.ex32.PosX = d.ex22.PosX; d.ex33.PosX = d.ex22.PosX2;

		d.ex11.PosY = d.ex22.PosY - d.ex11.DimY; d.ex21.PosY = d.ex22.PosY; d.ex31.PosY = d.ex22.PosY2;
		d.ex12.PosY = d.ex22.PosY - d.ex12.DimY; d.ex32.PosY = d.ex22.PosY2;
		d.ex13.PosY = d.ex22.PosY - d.ex13.DimY; d.ex23.PosY = d.ex22.PosY; d.ex33.PosY = d.ex22.PosY2;

		if (this.decoLogSize === true) {
			this.decoLogArray[d.main.container] = { 
				'containerSize': {'ContainerSizeX':d.main.ContainerSizeX,	'ContainerSizeY':d.main.ContainerSizeY },
				'maxValues': {'Col1XMax':Col1XMax, 'Col3XMax':Col3XMax, 'Lin1YMax':Lin1YMax, 'Lin3YMax':Lin3YMax},
				'ex11': { 'PosX':d.ex11.PosX,	'PosY':d.ex11.PosY,	'DimX':d.ex11.DimX,	'DimY':d.ex11.DimY },
				'ex12': { 'PosX':d.ex12.PosX,	'PosY':d.ex12.PosY,	'DimX':d.ex12.DimX,	'DimY':d.ex12.DimY },
				'ex13': { 'PosX':d.ex13.PosX,	'PosY':d.ex13.PosY,	'DimX':d.ex13.DimX,	'DimY':d.ex13.DimY },
				'ex21': { 'PosX':d.ex21.PosX,	'PosY':d.ex21.PosY,	'DimX':d.ex21.DimX,	'DimY':d.ex21.DimY },
				'ex22': { 'PosX':d.ex22.PosX,	'PosY':d.ex22.PosY,	'DimX':d.ex22.DimX,	'DimY':d.ex22.DimY },
				'ex23': { 'PosX':d.ex23.PosX,	'PosY':d.ex23.PosY,	'DimX':d.ex23.DimX,	'DimY':d.ex23.DimY },
				'ex31': { 'PosX':d.ex31.PosX,	'PosY':d.ex31.PosY,	'DimX':d.ex31.DimX,	'DimY':d.ex31.DimY },
				'ex32': { 'PosX':d.ex32.PosX,	'PosY':d.ex32.PosY,	'DimX':d.ex32.DimX,	'DimY':d.ex32.DimY },
				'ex33': { 'PosX':d.ex33.PosX,	'PosY':d.ex33.PosY,	'DimX':d.ex33.DimX,	'DimY':d.ex33.DimY },
			} 
		}
		let dl = ['ex11', 'ex12', 'ex13', 'ex21', 'ex22', 'ex23', 'ex31', 'ex32', 'ex33'];
		this.setSizeAndPos(d, dl);
	}

	UpdateDeco50(d) {
		l.Log[this.dbgCalcDeco]('UpdateDeco50 processing ' + d.main.container + ' for module ' + d.main.module_name);
		let Col1XMax = Math.max(Number(d.ex11.DimX), Number(d.ex21.DimX), Number(d.ex31.DimX), Number(d.ex41.DimX), Number(d.ex51.DimX));
		let Col5XMax = Math.max(Number(d.ex15.DimX), Number(d.ex25.DimX), Number(d.ex35.DimX), Number(d.ex45.DimX), Number(d.ex55.DimX));
		let Lin1YMax = Math.max(Number(d.ex11.DimY), Number(d.ex12.DimY), Number(d.ex13.DimY), Number(d.ex14.DimY), Number(d.ex15.DimY));
		let Lin5YMax = Math.max(Number(d.ex51.DimY), Number(d.ex52.DimY), Number(d.ex53.DimY), Number(d.ex54.DimY), Number(d.ex55.DimY));

		d.ex22.DimX = d.main.ContainerSizeX - Col1XMax - Col5XMax;
		d.ex22.DimY = d.main.ContainerSizeY - Lin1YMax - Lin5YMax;
		d.ex22.PosX = Col1XMax;
		d.ex22.PosY = Lin1YMax;
		d.ex22.PosX1 = Col1XMax;
		d.ex22.PosY1 = Lin1YMax;
		d.ex22.PosX2 = Col1XMax + d.ex22.DimX;
		d.ex22.PosY2 = Lin1YMax;
		d.ex22.PosX3 = Col1XMax;
		d.ex22.PosY3 = Lin1YMax + d.ex22.DimY;
		d.ex22.PosX4 = Col1XMax + d.ex22.DimX;
		d.ex22.PosY4 = Lin1YMax + d.ex22.DimY;

		d.ex13.DimX = d.ex22.DimX - d.ex12.DimX - d.ex14.DimX;
		d.ex53.DimX = d.ex22.DimX - d.ex52.DimX - d.ex54.DimX;
		d.ex31.DimY = d.ex22.DimY - d.ex21.DimY - d.ex41.DimY;
		d.ex35.DimY = d.ex22.DimY - d.ex25.DimY - d.ex45.DimY;

		d.ex11.PosX = d.ex22.PosX1 - d.ex11.DimX; d.ex12.PosX = d.ex22.PosX1; d.ex13.PosX = d.ex22.PosX1 + d.ex12.DimX; d.ex14.PosX = d.ex22.PosX2 - d.ex14.DimX; d.ex15.PosX = d.ex22.PosX2;
		d.ex21.PosX = d.ex22.PosX1 - d.ex21.DimX; d.ex25.PosX = d.ex22.PosX2;
		d.ex31.PosX = d.ex22.PosX1 - d.ex31.DimX; d.ex35.PosX = d.ex22.PosX2;
		d.ex41.PosX = d.ex22.PosX1 - d.ex41.DimX; d.ex45.PosX = d.ex22.PosX2;
		d.ex51.PosX = d.ex22.PosX1 - d.ex51.DimX; d.ex52.PosX = d.ex22.PosX1; d.ex53.PosX = d.ex22.PosX1 + d.ex52.DimX; d.ex54.PosX = d.ex22.PosX2 - d.ex54.DimX; d.ex55.PosX = d.ex22.PosX2;

		d.ex11.PosY = d.ex22.PosY1 - d.ex11.DimY; d.ex12.PosY = d.ex22.PosY1 - d.ex12.DimY; d.ex13.PosY = d.ex22.PosY1 - d.ex13.DimY; d.ex14.PosY = d.ex22.PosY2 - d.ex14.DimY; d.ex15.PosY = d.ex22.PosY2 - d.ex15.DimY;
		d.ex21.PosY = d.ex22.PosY1; d.ex25.PosY = d.ex22.PosY2;
		d.ex31.PosY = d.ex22.PosY1 + d.ex21.DimY; d.ex35.PosY = d.ex22.PosY2 + d.ex25.DimY;
		d.ex41.PosY = d.ex22.PosY3 - d.ex41.DimY; d.ex45.PosY = d.ex22.PosY3 - d.ex45.DimY;
		d.ex51.PosY = d.ex22.PosY3; d.ex52.PosY = d.ex22.PosY3; d.ex53.PosY = d.ex22.PosY3; d.ex54.PosY = d.ex22.PosY3; d.ex55.PosY = d.ex22.PosY3;

		if (this.decoLogSize === true) {
			this.decoLogArray[d.main.container] = {
				'containerSize': {'ContainerSizeX':d.main.ContainerSizeX,	'ContainerSizeY':d.main.ContainerSizeY },
				'maxValues': {'Col1XMax':Col1XMax, 'Col5XMax':Col5XMax, 'Lin1YMax':Lin1YMax, 'Lin5YMax':Lin5YMax},
				'ex11': { 'PosX':d.ex11.PosX,	'PosY':d.ex11.PosY,	'DimX':d.ex11.DimX,	'DimY':d.ex11.DimY },
				'ex12': { 'PosX':d.ex12.PosX,	'PosY':d.ex12.PosY,	'DimX':d.ex12.DimX,	'DimY':d.ex12.DimY },
				'ex13': { 'PosX':d.ex13.PosX,	'PosY':d.ex13.PosY,	'DimX':d.ex13.DimX,	'DimY':d.ex13.DimY },
				'ex14': { 'PosX':d.ex14.PosX,	'PosY':d.ex14.PosY,	'DimX':d.ex14.DimX,	'DimY':d.ex14.DimY },
				'ex15': { 'PosX':d.ex15.PosX,	'PosY':d.ex15.PosY,	'DimX':d.ex15.DimX,	'DimY':d.ex15.DimY },
				'ex21': { 'PosX':d.ex21.PosX,	'PosY':d.ex21.PosY,	'DimX':d.ex21.DimX,	'DimY':d.ex21.DimY },
				'ex22': { 'PosX':d.ex22.PosX,	'PosY':d.ex22.PosY,	'DimX':d.ex22.DimX,	'DimY':d.ex22.DimY },
				'ex25': { 'PosX':d.ex25.PosX,	'PosY':d.ex25.PosY,	'DimX':d.ex25.DimX,	'DimY':d.ex25.DimY },
				'ex31': { 'PosX':d.ex31.PosX,	'PosY':d.ex31.PosY,	'DimX':d.ex31.DimX,	'DimY':d.ex31.DimY },
				'ex35': { 'PosX':d.ex35.PosX,	'PosY':d.ex35.PosY,	'DimX':d.ex35.DimX,	'DimY':d.ex35.DimY },
				'ex41': { 'PosX':d.ex41.PosX,	'PosY':d.ex41.PosY,	'DimX':d.ex41.DimX,	'DimY':d.ex41.DimY },
				'ex45': { 'PosX':d.ex45.PosX,	'PosY':d.ex45.PosY,	'DimX':d.ex45.DimX,	'DimY':d.ex45.DimY },
				'ex51': { 'PosX':d.ex51.PosX,	'PosY':d.ex51.PosY,	'DimX':d.ex51.DimX,	'DimY':d.ex51.DimY },
				'ex52': { 'PosX':d.ex52.PosX,	'PosY':d.ex52.PosY,	'DimX':d.ex52.DimX,	'DimY':d.ex52.DimY },
				'ex53': { 'PosX':d.ex53.PosX,	'PosY':d.ex53.PosY,	'DimX':d.ex53.DimX,	'DimY':d.ex53.DimY },
				'ex54': { 'PosX':d.ex54.PosX,	'PosY':d.ex54.PosY,	'DimX':d.ex54.DimX,	'DimY':d.ex54.DimY },
				'ex55': { 'PosX':d.ex55.PosX,	'PosY':d.ex55.PosY,	'DimX':d.ex55.DimX,	'DimY':d.ex55.DimY },
			};
		}
		let dl = ['ex11', 'ex12', 'ex13', 'ex14', 'ex15', 'ex21', 'ex22', 'ex25', 'ex31', 'ex35', 'ex41', 'ex45', 'ex51', 'ex52', 'ex53', 'ex54', 'ex55'];
		this.setSizeAndPos(d, dl);
	}

	UpdateDeco60(d) {
		l.Log[this.dbgCalcDeco]('UpdateDeco60 processing ' + d.main.container + ' for module ' + d.main.module_name);
		let Col1XMax = Math.max(Number(d.ex11.DimX), Number(d.ex21.DimX), Number(d.ex31.DimX), Number(d.ex41.DimX), Number(d.ex51.DimX));
		let Col5XMax = Math.max(Number(d.ex15.DimX), Number(d.ex25.DimX), Number(d.ex35.DimX), Number(d.ex45.DimX), Number(d.ex55.DimX));
		let Lin1YMax = Math.max(Number(d.ex11.DimY), Number(d.ex12.DimY), Number(d.ex13.DimY), Number(d.ex14.DimY), Number(d.ex15.DimY));
		let Lin5YMax = Math.max(Number(d.ex51.DimY), Number(d.ex52.DimY), Number(d.ex53.DimY), Number(d.ex54.DimY), Number(d.ex55.DimY));

		d.ex22.DimX = d.main.ContainerSizeX - Col1XMax - Col5XMax;
		d.ex22.DimY = d.main.ContainerSizeY - Lin1YMax - Lin5YMax;
		d.ex22.PosX = Col1XMax;
		d.ex22.PosY = Lin1YMax;
		d.ex22.PosX1 = Col1XMax;
		d.ex22.PosY1 = Lin1YMax;
		d.ex22.PosX2 = Col1XMax + d.ex22.DimX;
		d.ex22.PosY2 = Lin1YMax;
		d.ex22.PosX3 = Col1XMax;
		d.ex22.PosY3 = Lin1YMax + d.ex22.DimY;
		d.ex22.PosX4 = Col1XMax + d.ex22.DimX;
		d.ex22.PosY4 = Lin1YMax + d.ex22.DimY;

		d.ex13.DimX = d.ex22.DimX - d.ex12.DimX - d.ex14.DimX;
		d.ex53.DimX = d.ex22.DimX - d.ex52.DimX - d.ex54.DimX;
		d.ex31.DimY = d.ex22.DimY - d.ex21.DimY - d.ex41.DimY;
		d.ex35.DimY = d.ex22.DimY - d.ex25.DimY - d.ex45.DimY;

		if (d.in13.isEnabled == true) { d.in13.DimX = d.ex22.DimX - d.in11.DimX - d.in12.DimX - d.in14.DimX - d.in15.DimX; }
		if (d.in53.isEnabled == true) { d.in53.DimX = d.in13.DimX; }
		if (d.in31.isEnabled == true) { d.in31.DimY = d.ex22.DimY - d.in11.DimX - d.in21.DimX - d.in41.DimX - d.in51.DimX; }
		if (d.in35.isEnabled == true) { d.in35.DimY = d.in31.DimY; }

		d.ex11.PosX = d.ex22.PosX1 - d.ex11.DimX; d.ex12.PosX = d.ex22.PosX1; d.ex13.PosX = d.ex22.PosX1 + d.ex12.DimX; d.ex14.PosX = d.ex22.PosX2 - d.ex14.DimX; d.ex15.PosX = d.ex22.PosX2;
		d.ex21.PosX = d.ex22.PosX1 - d.ex21.DimX; d.ex25.PosX = d.ex22.PosX2;
		d.ex31.PosX = d.ex22.PosX1 - d.ex31.DimX; d.ex35.PosX = d.ex22.PosX2;
		d.ex41.PosX = d.ex22.PosX1 - d.ex41.DimX; d.ex45.PosX = d.ex22.PosX2;
		d.ex51.PosX = d.ex22.PosX1 - d.ex51.DimX; d.ex52.PosX = d.ex22.PosX1; d.ex53.PosX = d.ex22.PosX1 + d.ex52.DimX; d.ex54.PosX = d.ex22.PosX2 - d.ex54.DimX; d.ex55.PosX = d.ex22.PosX2;

		d.ex11.PosY = d.ex22.PosY1 - d.ex11.DimY; d.ex12.PosY = d.ex22.PosY1 - d.ex12.DimY; d.ex13.PosY = d.ex22.PosY1 - d.ex13.DimY; d.ex14.PosY = d.ex22.PosY2 - d.ex14.DimY; d.ex15.PosY = d.ex22.PosY2 - d.ex15.DimY;
		d.ex21.PosY = d.ex22.PosY1; d.ex25.PosY = d.ex22.PosY2;
		d.ex31.PosY = d.ex22.PosY1 + d.ex21.DimY; d.ex35.PosY = d.ex22.PosY2 + d.ex25.DimY;
		d.ex41.PosY = d.ex22.PosY3 - d.ex41.DimY; d.ex45.PosY = d.ex22.PosY3 - d.ex45.DimY;
		d.ex51.PosY = d.ex22.PosY3; d.ex52.PosY = d.ex22.PosY3; d.ex53.PosY = d.ex22.PosY3; d.ex54.PosY = d.ex22.PosY3; d.ex55.PosY = d.ex22.PosY3;

		if (d.in11.isEnabled == true) { d.in11.PosX = d.ex22.PosX1; d.in11.PosY = d.ex22.PosY1; }
		if (d.in12.isEnabled == true) { d.in12.PosX = d.ex22.PosX1 + d.in11.DimX; d.in12.PosY = d.ex22.PosY1; }
		if (d.in13.isEnabled == true) { d.in13.PosX = d.ex22.PosX1 + d.in11.DimX + d.in12.DimX; d.in13.PosY = d.ex22.PosY1; }

		if (d.in14.isEnabled == true) { d.in14.PosX = d.in13.PosX + d.in13.DimX; d.in14.PosY = d.ex22.PosY1; }
		if (d.in15.isEnabled == true) { d.in15.PosX = d.in13.PosX + d.in13.DimX + d.in14.DimX; d.in15.PosY = d.ex22.PosY1; }
		// if ( d.in14.isEnabled == true ) { d.in14.PosX = d.ex22.PosX2 - d.ex14.DimX - d.ex15.DimX;		d.in14.PosY = d.ex22.PosY1;									}
		// if ( d.in15.isEnabled == true ) { d.in15.PosX = d.ex22.PosX2 - d.ex15.DimX;						d.in15.PosY = d.ex22.PosY1;									}
		if (d.in21.isEnabled == true) { d.in21.PosX = d.ex22.PosX1; d.in21.PosY = d.ex22.PosY1 + d.in11.DimY; }
		if (d.in25.isEnabled == true) { d.in25.PosX = d.ex22.PosX2 - d.ex25.DimX; d.in25.PosY = d.ex22.PosY1 + d.ex15.DimY; }
		if (d.in31.isEnabled == true) { d.in31.PosX = d.ex22.PosX1; d.in31.PosY = d.ex22.PosY1 + d.in11.DimY + d.in21.DimY; }
		if (d.in35.isEnabled == true) { d.in35.PosX = d.ex22.PosX2 - d.ex35.DimX; d.in35.PosY = d.ex22.PosY1 + d.ex15.DimY + d.ex25.DimY; }
		if (d.in41.isEnabled == true) { d.in41.PosX = d.ex22.PosX1; d.in41.PosY = d.ex22.PosY3 - d.in41.DimY - d.in51.DimY; }
		if (d.in45.isEnabled == true) { d.in45.PosX = d.ex22.PosX2 - d.ex45.DimX; d.in45.PosY = d.ex22.PosY3 - d.ex45.DimY - d.ex55.DimY; }
		if (d.in51.isEnabled == true) { d.in51.PosX = d.ex22.PosX1; d.in51.PosY = d.ex22.PosY3 - d.in51.DimY; }
		if (d.in52.isEnabled == true) { d.in52.PosX = d.ex22.PosX1 + d.in51.DimX; d.in52.PosY = d.ex22.PosY3 - d.ex52.DimY; }
		if (d.in53.isEnabled == true) { d.in53.PosX = d.ex22.PosX1 + d.in51.DimX + d.in52.DimX; d.in53.PosY = d.ex22.PosY3 - d.ex53.DimY; }
		if (d.in54.isEnabled == true) { d.in54.PosX = d.ex22.PosX2 - d.ex54.DimX - d.ex55.DimX; d.in54.PosY = d.ex22.PosY3 - d.ex54.DimY; }
		if (d.in55.isEnabled == true) { d.in55.PosX = d.ex22.PosX2 - d.ex55.DimX; d.in55.PosY = d.ex22.PosY3 - d.ex55.DimY; }

		if (this.decoLogSize === true) {
			this.decoLogArray[d.main.container] = { 
				'containerSize': {'ContainerSizeX':d.main.ContainerSizeX,	'ContainerSizeY':d.main.ContainerSizeY },
				'maxValues': {'Col1XMax':Col1XMax, 'Col5XMax':Col5XMax, 'Lin1YMax':Lin1YMax, 'Lin5YMax':Lin5YMax},
				'ex11': { 'PosX':d.ex11.PosX,	'PosY':d.ex11.PosY,	'DimX':d.ex11.DimX,	'DimY':d.ex11.DimY },
				'ex12': { 'PosX':d.ex12.PosX,	'PosY':d.ex12.PosY,	'DimX':d.ex12.DimX,	'DimY':d.ex12.DimY },
				'ex13': { 'PosX':d.ex13.PosX,	'PosY':d.ex13.PosY,	'DimX':d.ex13.DimX,	'DimY':d.ex13.DimY },
				'ex14': { 'PosX':d.ex14.PosX,	'PosY':d.ex14.PosY,	'DimX':d.ex14.DimX,	'DimY':d.ex14.DimY },
				'ex15': { 'PosX':d.ex15.PosX,	'PosY':d.ex15.PosY,	'DimX':d.ex15.DimX,	'DimY':d.ex15.DimY },
				'ex21': { 'PosX':d.ex21.PosX,	'PosY':d.ex21.PosY,	'DimX':d.ex21.DimX,	'DimY':d.ex21.DimY },
				'ex22': { 'PosX':d.ex22.PosX,	'PosY':d.ex22.PosY,	'DimX':d.ex22.DimX,	'DimY':d.ex22.DimY },
				'ex25': { 'PosX':d.ex25.PosX,	'PosY':d.ex25.PosY,	'DimX':d.ex25.DimX,	'DimY':d.ex25.DimY },
				'ex31': { 'PosX':d.ex31.PosX,	'PosY':d.ex31.PosY,	'DimX':d.ex31.DimX,	'DimY':d.ex31.DimY },
				'ex35': { 'PosX':d.ex35.PosX,	'PosY':d.ex35.PosY,	'DimX':d.ex35.DimX,	'DimY':d.ex35.DimY },
				'ex41': { 'PosX':d.ex41.PosX,	'PosY':d.ex41.PosY,	'DimX':d.ex41.DimX,	'DimY':d.ex41.DimY },
				'ex45': { 'PosX':d.ex45.PosX,	'PosY':d.ex45.PosY,	'DimX':d.ex45.DimX,	'DimY':d.ex45.DimY },
				'ex51': { 'PosX':d.ex51.PosX,	'PosY':d.ex51.PosY,	'DimX':d.ex51.DimX,	'DimY':d.ex51.DimY },
				'ex52': { 'PosX':d.ex52.PosX,	'PosY':d.ex52.PosY,	'DimX':d.ex52.DimX,	'DimY':d.ex52.DimY },
				'ex53': { 'PosX':d.ex53.PosX,	'PosY':d.ex53.PosY,	'DimX':d.ex53.DimX,	'DimY':d.ex53.DimY },
				'ex54': { 'PosX':d.ex54.PosX,	'PosY':d.ex54.PosY,	'DimX':d.ex54.DimX,	'DimY':d.ex54.DimY },
				'ex55': { 'PosX':d.ex55.PosX,	'PosY':d.ex55.PosY,	'DimX':d.ex55.DimX,	'DimY':d.ex55.DimY },

				'in11': { 'PosX':d.in11.PosX,	'PosY':d.in11.PosY,	'DimX':d.in11.DimX,	'DimY':d.in11.DimY },
				'in12': { 'PosX':d.in12.PosX,	'PosY':d.in12.PosY,	'DimX':d.in12.DimX,	'DimY':d.in12.DimY },
				'in13': { 'PosX':d.in13.PosX,	'PosY':d.in13.PosY,	'DimX':d.in13.DimX,	'DimY':d.in13.DimY },
				'in14': { 'PosX':d.in14.PosX,	'PosY':d.in14.PosY,	'DimX':d.in14.DimX,	'DimY':d.in14.DimY },
				'in15': { 'PosX':d.in15.PosX,	'PosY':d.in15.PosY,	'DimX':d.in15.DimX,	'DimY':d.in15.DimY },
				'in21': { 'PosX':d.in21.PosX,	'PosY':d.in21.PosY,	'DimX':d.in21.DimX,	'DimY':d.in21.DimY },
				'in22': { 'PosX':d.in22.PosX,	'PosY':d.in22.PosY,	'DimX':d.in22.DimX,	'DimY':d.in22.DimY },
				'in25': { 'PosX':d.in25.PosX,	'PosY':d.in25.PosY,	'DimX':d.in25.DimX,	'DimY':d.in25.DimY },
				'in31': { 'PosX':d.in31.PosX,	'PosY':d.in31.PosY,	'DimX':d.in31.DimX,	'DimY':d.in31.DimY },
				'in35': { 'PosX':d.in35.PosX,	'PosY':d.in35.PosY,	'DimX':d.in35.DimX,	'DimY':d.in35.DimY },
				'in41': { 'PosX':d.in41.PosX,	'PosY':d.in41.PosY,	'DimX':d.in41.DimX,	'DimY':d.in41.DimY },
				'in45': { 'PosX':d.in45.PosX,	'PosY':d.in45.PosY,	'DimX':d.in45.DimX,	'DimY':d.in45.DimY },
				'in51': { 'PosX':d.in51.PosX,	'PosY':d.in51.PosY,	'DimX':d.in51.DimX,	'DimY':d.in51.DimY },
				'in52': { 'PosX':d.in52.PosX,	'PosY':d.in52.PosY,	'DimX':d.in52.DimX,	'DimY':d.in52.DimY },
				'in53': { 'PosX':d.in53.PosX,	'PosY':d.in53.PosY,	'DimX':d.in53.DimX,	'DimY':d.in53.DimY },
				'in54': { 'PosX':d.in54.PosX,	'PosY':d.in54.PosY,	'DimX':d.in54.DimX,	'DimY':d.in54.DimY },
				'in55': { 'PosX':d.in55.PosX,	'PosY':d.in55.PosY,	'DimX':d.in55.DimX,	'DimY':d.in55.DimY },
			} 
		}


		let dl = [
			'ex11', 'ex12', 'ex13', 'ex14', 'ex15', 'ex21', 'ex22', 'ex25', 'ex31', 'ex35', 'ex41', 'ex45', 'ex51', 'ex52', 'ex53', 'ex54', 'ex55',
			'in11', 'in12', 'in13', 'in14', 'in15', 'in21', 'in25', 'in31', 'in35', 'in41', 'in45', 'in51', 'in52', 'in53', 'in54', 'in55'
		];
		// this.decoLogSize = true;
		this.setSizeAndPos(d, dl);
		// this.decoLogSize = false;
	}

	setSizeAndPos(d, dl) {
		this.logArray = {};
		for (let dv in dl) {
			let dd = d[dl[dv]];
			if (dd.isEnabled === true) {
				let Obj = dd.DivObj.style;
				Obj.width = dd.DimX + 'px';
				Obj.height = dd.DimY + 'px';
				Obj.left = dd.PosX + 'px';
				Obj.top = dd.PosY + 'px';

			}
		}
	}
}

