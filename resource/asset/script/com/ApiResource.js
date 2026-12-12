import { ApiTransceiver } from './ApiTransceiver';

export default class ApiResource{
	loading = false;
	code = null;
	message = null;
	data = null;
	path = '/';
	method = 'GET';
	static codeMap = {
		uncaught:-1,
		success:0,
		empty:1,
		invalid:2,
		notUnique:3,
		processError:4,
		serverError:5
	}
	static codeGroups = {
		gDomain: [this.codeMap.empty, this.codeMap.invalid, this.codeMap.notUnique],
		gSystem: [this.codeMap.uncaught, this.codeMap.processError, this.codeMap.serverError]
	};
	constructor(path = '/', method = 'GET'){
		this.path = path;
		this.method = method;
	}
	async request(body){
		this.loading = true;
		try{
			const result = await ApiTransceiver.request(this.path,this.method,body);
			this.code = result.code;
			this.message = result.message;
			this.data = result.data;
			return this;
		}finally{
			this.loading = false;
		}
	}
	inDomainError(){
		return ApiResource.codeGroups.gDomain.includes(this.code);
	}
	inSystemError(){
		return ApiResource.codeGroups.gSystem.includes(this.code);
	}
}
