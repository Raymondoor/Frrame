import ApiResource from '../com/ApiResource';

/**
 * @returns {Promise<ApiResource>}
 */
export async function probe(){
	return await new ApiResource('/status','GET').request();
}
