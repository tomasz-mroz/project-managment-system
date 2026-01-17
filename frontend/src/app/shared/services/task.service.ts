import { Injectable } from '@angular/core';
import { HttpClient, HttpErrorResponse } from '@angular/common/http';
import { Observable, ReplaySubject, throwError } from 'rxjs';
import { catchError, first, take } from 'rxjs/operators';
import { Task } from '../interface/task';
import { Uuid } from '../interface/response/uuid';
import { CountedAndPaginated } from '../interface/response/counted-and-paginated';
import { Task as TaskInterface } from '../interface/task';
import {FilterService} from "./filter.service";

@Injectable({
  providedIn: 'root'
})
export class TaskService {
  private readonly tasksListSubject: ReplaySubject<CountedAndPaginated<Task>>
    = new ReplaySubject<CountedAndPaginated<Task>>(1);

  constructor(
    private httpClient: HttpClient,
    private filterService: FilterService,
  ) {}

  public loadList(page: number, pageSize: number, filters: object, sort?: { sortBy?: string, sortOrder?: string }): void {
    const sortBy = sort?.sortBy || 'createdAt';
    const sortOrder = sort?.sortOrder || 'ASC';

    this.httpClient.get(`/rest/api/task?page=${page + 1}&pageSize=${pageSize}&sortBy=${sortBy}&sortOrder=${sortOrder}&` + this.filterService.parseFilters(filters))
      .pipe(take(1))
      .subscribe((result: CountedAndPaginated<Task>) => {
        this.tasksListSubject.next(result);
      });
  }

  public getTask(uuid: string): Observable<TaskInterface> {
    return this.httpClient.get(`/rest/api/task/${uuid}`)
      .pipe(first()) as Observable<TaskInterface>;
  }

  public addTask(formData: object): Observable<Uuid> {
    return this.httpClient.post<Uuid>('/rest/api/task', formData)
      .pipe(take(1));
  }

  public updateTask(uuid: string, updatedTask: Partial<Task>): Observable<Task> {
    return this.httpClient.put<Task>(`/rest/api/task/${uuid}`, updatedTask)
      .pipe(first());
  }

  public deleteTask(uuid: string): Observable<any> {
    return this.httpClient.delete(`/rest/api/task/${uuid}`)
      .pipe(first());
  }

  downloadReport(filters: object): Observable<Uuid> {
    return this.httpClient.post(`/rest/crm/task/method/report?` + this.filterService.parseFilters(filters), {})
      .pipe(first()) as Observable<Uuid>;
  }

  public getTasksListSubject(): ReplaySubject<CountedAndPaginated<Task>> {
    return this.tasksListSubject;
  }
}
