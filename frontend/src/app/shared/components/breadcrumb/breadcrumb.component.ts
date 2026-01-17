// import { AfterViewInit, Component, Input, inject } from '@angular/core';
// import { Title } from '@angular/platform-browser';
// import { MatIcon } from '@angular/material/icon';
// import { NgIf } from '@angular/common';

// @Component({
//   selector: 'app-breadcrumb',
//   templateUrl: './breadcrumb.component.html',
//   styleUrls: ['./breadcrumb.component.scss'],
//   standalone: true,
//   imports: [MatIcon, NgIf]
// })
// export class BreadcrumbComponent implements AfterViewInit {
//   private titleService = inject(Title);

//   @Input() parentName: string = '';
//   @Input() name: string = '';
//   @Input() master: string = '';

//   ngAfterViewInit(): void {
//     this.titleService.setTitle(this.parentName + ' > ' + this.name + ' :: PM System');
//   }
// }