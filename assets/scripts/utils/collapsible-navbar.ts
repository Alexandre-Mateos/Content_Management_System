class CollapsibleNavbar {
    private navBar: HTMLElement;
    private button: HTMLButtonElement;
    private links: NodeListOf<HTMLLIElement>;
    private icon: HTMLElement|null;
    private isCollapsed: boolean = false;

    constructor(navBar: HTMLElement, button: HTMLButtonElement) {
        this.navBar = navBar;
        this.button = button;
        this.links = this.navBar.querySelectorAll('li');
        const icon = this.button.querySelector('i');
        this.icon = this.button.querySelector('i');
    }

    init(): void
    {
       this.button.addEventListener('click', ()=>{
           this.isCollapsed = !this.isCollapsed;

           this.links.forEach((li)=>{
               li.classList.toggle('invisible', this.isCollapsed);
               li.classList.toggle('visible', !this.isCollapsed);
           });

           this.navBar.classList.toggle('w-48', !this.isCollapsed);
           this.navBar.classList.toggle('w-0', this.isCollapsed);

           if(this.icon){
               this.icon.classList.toggle('rotate-180', !this.isCollapsed);
               this.icon.classList.toggle('rotate-180', this.isCollapsed);
           }

       });
    }
}

document.addEventListener('DOMContentLoaded', ()=>{
    const navbar: HTMLElement|null = document.querySelector('[data-collapsible-navbar]');
    const button: HTMLButtonElement|null = document.querySelector('[data-navbar-button]');

    if(!navbar || !button){
        return;
    }
    const collapsibleNavbar = new CollapsibleNavbar(navbar, button);
    collapsibleNavbar.init();
});
