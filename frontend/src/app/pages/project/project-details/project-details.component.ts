import { Component } from '@angular/core';

@Component({
  selector: 'app-project-details',
  imports: [],
  templateUrl: './project-details.component.html',
  styleUrl: './project-details.component.scss'
})
export class ProjectDetailsComponent implements OnInit, OnDestroy {
    private destroyed$: ReplaySubject<boolean> = new ReplaySubject<boolean>(1);

  uuid?: string = null;
  projectObject?: Project;
  note: ReplaySubject<Project> = new ReplaySubject<Project>(1);
  modify = false;

}
