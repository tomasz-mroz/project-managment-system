import { Component } from '@angular/core';

@Component({
  selector: 'app-project-details-view',
  imports: [],
  templateUrl: './project-details-view.component.html',
  styleUrl: './project-details-view.component.scss'
})
export class ProjectDetailsViewComponent {

  @Input() project: Observable<Project>;
  @Output() modifyClicked = new EventEmitter<void>();

  projectObject?: Project;



    modify(): void {
    this.modifyClicked.emit();
  }

}
