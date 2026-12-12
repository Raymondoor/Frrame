/**
 * safely `querySelect()`s an element, even if they don't exist it does not throw an exception and disrupt other scripts. still allows running methods, by creating a fake hidden element
 * @param {string} elementName 
 * @param {HTMLElement|null} parentElement 
 * @returns {HTMLElement|HTMLElement[]}
 */
export function getFrom(elementName, parentElement = null, all = false){
	let el;
	if(all){
		el = parentElement ? parentElement.querySelectorAll(elementName) : document.querySelectorAll(elementName);
	}else{
		el = parentElement ? parentElement.querySelector(elementName) : document.querySelector(elementName);
	}
	if(el){
		return el;
	}else{
		console.error('Element name: "'+elementName+'" not found.');
		let fake = document.createElement('span');
		fake.style.display = 'none';
		return fake;
	}
}

/**
 * register a callback to Event Manager, easily start or remove the listener without calling the long method name every time.
 * @param {HTMLElement} el
 * @param {string} type
 * @param {EventListenerOrEventListenerObject} listener
 * @param {boolean|AddEventListenerOptions} [options]
 * @returns {{ listener: EventListenerOrEventListenerObject, listen: (active?: boolean) => void, remove: () => void }}
 */
export function addManagedEventListener(el, type, listener, options){
	let active = false;
	const listen = (state = true)=>{
		if(state === active)return;
		active = state;
		if(active){
			el.addEventListener(type, listener, options);
		}else{
			el.removeEventListener(type, listener, options);
		}
	};
	return {
		listener,
		listen,
		remove: () => listen(false)
	};
}

/**
 * simply runs `window.location.assign(url)`
 * @param {string|URL} url 
 */
export function redirect(url){
	window.location.assign(url);
}

/**
 * Creates a reusable timeout that resets its countdown when started again.
 * @param {Function} callback
 * @param {number} delay
 * @returns {{
 *     callback: Function,
 *     start: (newDelay?: number) => void,
 *     cancel: () => void,
 *     flush: () => void,
 *     pending: () => boolean
 * }}
 */
export function setManagedTimeout(callback, delay){
	let timer = null;
	let currentDelay = delay;
	const cancel = ()=>{
		if(timer !== null){
			clearTimeout(timer);
			timer = null;
		}
	};
	const start = (newDelay = currentDelay)=>{
		cancel();
		currentDelay = newDelay;
		timer = setTimeout(()=>{
			timer = null;
			callback();
		}, currentDelay);
	};
	const flush = ()=>{
		if(timer === null)return;
		cancel();
		callback();
	};
	return {
		callback,
		start,
		cancel,
		flush,
		pending: ()=>timer !== null
	};
}