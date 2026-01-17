import {AfterViewInit, Component, Input, OnDestroy, ViewChild} from '@angular/core';
import {Observable, ReplaySubject} from 'rxjs';
import {MatDialog} from '@angular/material/dialog';
import {ActivatedRoute, Router, RouterLink} from '@angular/router';
import {MatSnackBar} from '@angular/material/snack-bar';
import {ProjectService} from '../../../shared/services/project.service';
import {Project} from '../../../shared/interface/project';
import {CountedAndPaginated} from '../../../shared/interface/response/counted-and-paginated';
import {takeUntil, tap} from 'rxjs/operators';
import {MatPaginator} from '@angular/material/paginator';
import {DatePipe} from '@angular/common';
import {MatCell, MatColumnDef, MatHeaderCell, MatHeaderRow, MatRow, MatTable} from '@angular/material/table';

@Component({
  selector: 'app-project-list-all',
  imports: [
    MatPaginator,
    RouterLink,
    DatePipe,
    MatTable,
    MatHeaderCell,
    MatColumnDef,
    MatCell,
    MatHeaderRow,
    MatRow
  ],
  templateUrl: './project-list-all.component.html',
  styleUrl: './project-list-all.component.scss'
})
export class ProjectListAllComponent implements AfterViewInit, OnDestroy {
  @Input() project!: Observable<Project[]>
  @ViewChild(MatPaginator) paginator!: MatPaginator

  initialFilters: any;
  displayedColumns: string[] = [
    'name',
    'description',
  ];
  totalData = 0;
  // typeIds?: number[] = null;
  // userPermissions: ReplaySubject<UserPermissions>;
  sortBy = null;
  sortOrder = null;
  projects: Project[] = [];

  private destroyed$: ReplaySubject<boolean> = new ReplaySubject<boolean>(1);

  constructor(
    public dialog: MatDialog,
    private projectService: ProjectService,
    // private filterService: FilterService,
    private activatedRoute: ActivatedRoute,
    private snack: MatSnackBar,
    // private store: Store<StoreRootState>,
    private router: Router
  ) {
    this.projectService.getProjectsListSubject()
      .pipe(
        takeUntil(this.destroyed$),
        tap((e: CountedAndPaginated<Project>) => {
          this.projects = [...e.items];
          this.totalData = e.pagination.total;
        })
      ).subscribe();
    this.parseFilters();
  }

  ngOnDestroy(): void {
        throw new Error("Method not implemented.");
    }

  ngAfterViewInit(): void {
        throw new Error("Method not implemented.");
    }

  parseFilters(filters?: any): void {
    // this.initialFilters = this.filterService.parseFiltersFromQueryParams({
    //   partner: 'string',
    //   ofwca: 'string',
    //   contains$partnerOutsideStructure: 'string',
    //   gte$meetingDateTime: 'date',
    //   lte$meetingDateTime: 'date',
    //   tookPlace: 'int',
    //   typeOfMeeting: 'int',
    //   regional: 'string[]',
    //   username: 'string',
    // }, filters);
    //
    // if (!filters || Object.keys(filters).length === 0) {
    //   this.initialFilters.tookPlace = 0;
    // }
    //
    // this.sortBy = filters?.sortBy || 'meetingDateTime';
    // this.sortOrder = filters?.sortOrder ? filters.sortOrder.toUpperCase() : 'DESC';
  }

  loadListData(): void {
    this.projectService.loadList(
      this.paginator.pageIndex,
      this.paginator.pageSize,
      this.initialFilters,
      // {
      //   sortBy: this.sortBy,
      //   sortOrder: this.sortOrder
      // }
    );
  }

  filter(): void {
    // const formValues = {...this.filtersForm.value};
    // for (const key in formValues) {
    //   if (formValues[key] === undefined) {
    //     delete formValues[key];
    //   }
    // }
    //
    // if (this.embeddedView) {
    //   if (this.paginator.pageIndex === 0) {
    //     this.loadListData();
    //   } else {
    //     this.paginator.firstPage();
    //   }
    // } else {
    //   this.router.navigate([this.activatedRoute.snapshot.routeConfig.path,
    //     this.filterService.parseFiltersToQueryParams({
    //       page: 0,
    //       pageSize: this.paginator.pageSize,
    //       sortBy: this.sortBy,
    //       sortOrder: this.sortOrder,
    //       ...formValues
    //     })
    //   ]);
    // }
  }

  buildFilters(): any {
    // const filters = { ...this.initialFilters };
    // if (this.typeIds !== null) {
    //   filters.in$type = this.typeIds;
    // }
    // return filters;
  }

  resetFilters(): void {
    // this.filtersForm.resetForm();
    // this.initialFilters.tookPlace = undefined;
    //
    // if (this.embeddedView) {
    //   this.loadListData();
    // } else {
    //   this.router.navigate([this.activatedRoute.snapshot.routeConfig.path, {
    //     page: 0,
    //     pageSize: this.paginator.pageSize,
    //   }]);
    // }
  }
}
