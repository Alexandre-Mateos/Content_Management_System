import {ISubMenu} from "./i-sub-menu";

class CollapsibleNavbar {
    private navBar: HTMLElement;
    private navBarButton: HTMLButtonElement;
    private subMenuMap: Map<HTMLButtonElement, ISubMenu>;
    private navBarIcon: HTMLElement | null;
    private isNavbarCollapsed: boolean = false;

    constructor(navBar: HTMLElement, button: HTMLButtonElement, collapsibleSubMenus: NodeListOf<HTMLLIElement>) {
        this.navBar = navBar;
        this.navBarButton = button;
        this.navBarIcon = this.navBarButton.querySelector('i');

        this.subMenuMap = new Map();
        collapsibleSubMenus.forEach((item) => {
            const button: HTMLButtonElement | null = item.querySelector('button');
            const content: HTMLDivElement | null = item.querySelector('div');
            const icon: HTMLElement | null = item.querySelector('i');

            if (!button || !content || !icon) {
                return;
            }

            this.subMenuMap.set(button, { content: content, icon: icon, isOpen: false });
        });
    }

    init(): void {
        this.navBarButton.addEventListener('click', () => {
            this.isNavbarCollapsed = !this.isNavbarCollapsed;

            this.toggleNavbarCollapsedState();
            this.toggleIconRotation(this.navBarIcon, this.isNavbarCollapsed);
        });

        this.subMenuMap.forEach((subMenu, button) => {
           button.addEventListener('click', ()=>{
               this.toggleSubMenu(button, subMenu);
               this.toggleIconRotation(subMenu.icon, subMenu.isOpen);
           });
        });
    }

    toggleNavbarCollapsedState(): void
    {
        this.navBar.classList.toggle('w-48', !this.isNavbarCollapsed);
        this.navBar.classList.toggle('w-0', this.isNavbarCollapsed);
        this.navBar.classList.toggle('invisible', this.isNavbarCollapsed);
    }

    toggleIconRotation(icon: HTMLElement|null, state: boolean): void
    {
        icon?.classList.toggle('rotate-180', state);
    }

    toggleSubMenu(button: HTMLButtonElement, subMenu: ISubMenu): void
    {
        subMenu.isOpen = !subMenu.isOpen;

        subMenu.content.classList.toggle('grid-rows-[1fr]', subMenu.isOpen);
        subMenu.content.classList.toggle('grid-rows-[0fr]', !subMenu.isOpen);
        subMenu.content.classList.toggle('invisible', !subMenu.isOpen);
        button.setAttribute('aria-expanded', String(subMenu.isOpen));
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const navbar: HTMLElement | null = document.querySelector('[data-collapsible-navbar]');
    const navBarButton: HTMLButtonElement | null = document.querySelector('[data-navbar-button]');
    const collapsibleSubMenus : NodeListOf<HTMLLIElement> | null = document.querySelectorAll('[data-collapsible-submenu]')

    if (!navbar || !navBarButton || !collapsibleSubMenus) {
        return;
    }
    const collapsibleNavbar = new CollapsibleNavbar(navbar, navBarButton, collapsibleSubMenus);
    collapsibleNavbar.init();
});
