import "../../style/page/home.css";
import ApiResource from '../com/ApiResource';
import { getFrom } from '../common/shortcut';
import { probe } from '../feature/status';

export async function mount(container){
	const message = getFrom('#welcomeStatus', container);
	message.dataset.state = 'pending';
	const api = await probe();
	message.textContent = api.message;
	if(api.code === ApiResource.codeMap.success){
		message.dataset.state = 'success';
		return;
	}
	message.dataset.state = api.inSystemError() ? 'system' : 'domain';
}
export async function unmount(){

}
