const modules = import.meta.glob('./page/**/*.js');

const page = window.INDEX;
const path = `./page/${page}.js`;
if(modules[path]){
	const module = await modules[path]();
	const container = document.querySelector('main') ?? document.body;
	await module.mount?.(container);
	if(module.unmount){
		window.addEventListener('pagehide', ()=>module.unmount(), {once: true});
	}
}else{
	console.warn(`No page script found for: ${path}`);
}
