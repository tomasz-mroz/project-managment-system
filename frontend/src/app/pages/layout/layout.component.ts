import { Component, inject } from '@angular/core';
import {NgClass} from '@angular/common';
import {Router, RouterLink, RouterLinkActive, RouterOutlet} from '@angular/router';
import {MatIcon} from '@angular/material/icon';

@Component({
  selector: 'app-layout',
  templateUrl: './layout.component.html',
  imports: [
    NgClass,
    RouterLink,
    MatIcon,
    RouterOutlet,
    RouterLinkActive,
  ],
  styleUrl: './layout.component.scss'
})
export class LayoutComponent {
  isSidebarClosed = false;
  activeMenu: string | null = null;
  router = inject(Router);

  sections = [
    {
      title: 'Hello World',
      content: 'Lorem ipsum dolor sit amet consectetur adipisicing elit...'
    },
    {
      title: 'Example Heading',
      content: 'Lorem ipsum dolor sit amet consectetur, adipisicing elit...'
    },
    {
      title: 'Lorem Ipsum',
      content: 'Lorem ipsum dolor sit amet, consectetur adipisicing elit...'
    }
  ];

  toggleSidebar(): void {
    this.isSidebarClosed = !this.isSidebarClosed;
    this.activeMenu = null;
  }

  toggleSubMenu(menu: string): void {
    this.activeMenu = this.activeMenu === menu ? null : menu;
    if (this.isSidebarClosed) {
      this.isSidebarClosed = false;
    }
  }
  logout(): void {
    this.router.navigate(['login']);
  }
}
