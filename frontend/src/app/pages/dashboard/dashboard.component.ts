import { Component } from '@angular/core';
import {NgForOf} from '@angular/common';
import {MatCard} from '@angular/material/card';

@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [
    NgForOf,
    MatCard,
  ],
  templateUrl: './dashboard.component.html',
  styleUrl: './dashboard.component.scss'
})
export class DashboardComponent {
  list1 = ['Element 1', 'Element 2', 'Element 3'];
  list2 = ['Pozycja A', 'Pozycja B', 'Pozycja C'];
  list3 = ['Wpis X', 'Wpis Y', 'Wpis Z'];
}
