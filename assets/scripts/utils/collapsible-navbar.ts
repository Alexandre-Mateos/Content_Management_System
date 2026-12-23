class CollapsibleNavbar {
    private navBar: HTMLElement;
    private button: HTMLButtonElement;
    private links: NodeListOf<HTMLAnchorElement>;
    private icon: HTMLElement | null;
    private isCollapsed: boolean = false;

    constructor(navBar: HTMLElement, button: HTMLButtonElement) {
        this.navBar = navBar;
        this.button = button;
        this.links = this.navBar.querySelectorAll('a');
        this.icon = this.button.querySelector('i');
    }

    init(): void {
        this.button.addEventListener('click', () => {
            this.isCollapsed = !this.isCollapsed;

            this.toggleLinksVisibility();
            this.toggleNavbarCollapsedState();
            this.toggleIconRotation();
        });
    }

    toggleLinksVisibility(): void
    {
        this.links.forEach((link) => {
            link.classList.toggle('invisible', this.isCollapsed);
            link.classList.toggle('visible', !this.isCollapsed);
        });
    }

    toggleNavbarCollapsedState(): void
    {
        this.navBar.classList.toggle('w-48', !this.isCollapsed);
        this.navBar.classList.toggle('w-0', this.isCollapsed);
    }

    toggleIconRotation(): void
    {
        this.icon?.classList.toggle('rotate-180', this.isCollapsed);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const navbar: HTMLElement | null = document.querySelector('[data-collapsible-navbar]');
    const button: HTMLButtonElement | null = document.querySelector('[data-navbar-button]');

    if (!navbar || !button) {
        return;
    }
    const collapsibleNavbar = new CollapsibleNavbar(navbar, button);
    collapsibleNavbar.init();
});
