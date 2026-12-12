import "../../style/page/login.css";
import ApiResource from '../com/ApiResource';
import Url from '../common/Url';
import { getFrom, addManagedEventListener, redirect } from '../common/shortcut';
import { login } from '../feature/authentication';

let submit = null;

export async function mount(container){
	const form = getFrom('#loginForm', container);
	const button = getFrom('#loginSubmit', container);
	const message = getFrom('#loginMessage', container);
	submit = addManagedEventListener(form, 'submit', async (event)=>{
		event.preventDefault();
		if(button.disabled)return;
		button.disabled = true;
		message.dataset.state = 'pending';
		message.textContent = '';
		const field = new FormData(form);
		const api = await login(String(field.get('email') ?? ''), String(field.get('password') ?? ''));
		message.textContent = api.message;
		if(api.code === ApiResource.codeMap.success){
			message.dataset.state = 'success';
			redirect(Url.to(api.data.redirect));
			return;
		}
		message.dataset.state = api.inSystemError() ? 'system' : 'domain';
		button.disabled = false;
	});
	submit.listen();
}
export async function unmount(){
	submit?.remove();
	submit = null;
}
