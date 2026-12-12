import "../../style/page/manager.css";
import ApiResource from '../com/ApiResource';
import Url from '../common/Url';
import { getFrom, addManagedEventListener, redirect } from '../common/shortcut';
import { logout } from '../feature/authentication';

let click = null;

export async function mount(container){
	const button = getFrom('#logoutButton', container);
	const message = getFrom('#logoutMessage', container);
	click = addManagedEventListener(button, 'click', async ()=>{
		if(button.disabled)return;
		button.disabled = true;
		message.dataset.state = 'pending';
		const api = await logout();
		message.textContent = api.message;
		if(api.code === ApiResource.codeMap.success){
			message.dataset.state = 'success';
			redirect(Url.to(api.data.redirect));
			return;
		}
		message.dataset.state = api.inSystemError() ? 'system' : 'domain';
		button.disabled = false;
	});
	click.listen();
}
export async function unmount(){
	click?.remove();
	click = null;
}
