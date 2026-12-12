export default class Url{
	/**
	 * @param {boolean} path `true` if you only want the url path
	 * @returns {string}
	 */
	static home(path = false){
		const home = window.HOME_URL ?? window.location.origin;
		return path ? new URL(home).pathname.replace(/\/$/,'') : home;
	}
	static domain(){
		return new URL(Url.home()).host;
	}
	/**
	 * @param {string} path Application relative path, leading slash included
	 * @returns {string}
	 */
	static to(path = '/'){
		return Url.home()+path;
	}
}
