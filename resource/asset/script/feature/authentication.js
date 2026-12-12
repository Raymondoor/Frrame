import ApiResource from '../com/ApiResource';

/**
 * @param {string} email
 * @param {string} password
 * @returns {Promise<ApiResource>}
 */
export async function login(email, password){
	return await new ApiResource('/login','POST').request({email, password});
}

/**
 * @returns {Promise<ApiResource>}
 */
export async function logout(){
	return await new ApiResource('/logout','POST').request({});
}
