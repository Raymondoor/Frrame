import Url from '../common/Url';

export class ApiTransceiver{
	static UNCAUGHT = -1;
	static SUCCESS = 0;
    static REQ_EMPTY_DATA = 1;
    static REQ_INVALID_DATA = 2;
    static REQ_UNIQUE_FAIL = 3;
    static PROCESS_ERROR = 4;
    static SERVER_ERROR = 5;
	static async request(path = '/', method = 'POST', body = new FormData()){
		let options = {
			method: method,
			headers: { 'Accept': 'application/json'}
		};
		if(body instanceof FormData){
			options.body = body;
		}else if(body !== undefined){
			options.headers['Content-Type'] = 'application/json';
			options.body = JSON.stringify(body);
		}
		if(method === 'GET' || method === 'HEAD'){
			options.body = null;
		}
		try{
			const response = await fetch(Url.to(path), options);
    		return await response.json();
		}catch(error){
			return {
				code: this.UNCAUGHT, message: error.message, data: []
			};
		}
	}
}
