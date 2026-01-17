import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable, ReplaySubject } from 'rxjs';
import { first } from 'rxjs/operators';
import { Project, ProjectCreatePayload } from '../interface/project';
import { CountedAndPaginated } from '../interface/response/counted-and-paginated';

@Injectable({
  providedIn: 'root'
})
export class ProjectService {
  private projectsListSubject: ReplaySubject<CountedAndPaginated<Project>> 
    = new ReplaySubject<CountedAndPaginated<Project>>(1);

  constructor(private httpClient: HttpClient) {}

  /* ===================== CRUD ===================== */

  public createProject(payload: ProjectCreatePayload): Observable<Project> {
    return this.httpClient.post<Project>('/api/project', payload)
      .pipe(first());
  }

  public updateProject(uuid: string, payload: ProjectCreatePayload): Observable<Project> {
    return this.httpClient.put<Project>(`/api/project/${uuid}`, payload)
      .pipe(first());
  }

  public getProject(uuid: string): Observable<Project> {
    return this.httpClient.get<Project>(`/api/project/${uuid}`)
      .pipe(first());
  }

  /* ===================== LISTA ===================== */

  public loadList(
    page: number,
    pageSize: number,
    filters?: any,
    sort?: { sortBy?: string; sortOrder?: 'ASC' | 'DESC' }
  ): void {
    const sortBy = sort?.sortBy || 'createdAt';
    const sortOrder = sort?.sortOrder || 'DESC';
    
    let query = `?page=${page + 1}&pageSize=${pageSize}&sortBy=${sortBy}&sortOrder=${sortOrder}`;
    
    if (filters) {
      Object.keys(filters).forEach(key => {
        const value = filters[key];
        if (value !== null && value !== undefined && value !== '') {
          if (Array.isArray(value)) {
            value.forEach(v => {
              if (v !== null && v !== undefined) {
                query += `&${key}=${v}`;
              }
            });
          } else {
            query += `&${key}=${value}`;
          }
        }
      });
    }
    
    this.httpClient.get<CountedAndPaginated<Project>>(`/api/project${query}`)
      .pipe(first())
      .subscribe({
        next: result => this.projectsListSubject.next(result),
        error: err => console.error('Project list load error', err)
      });
  }

  public getProjectsListSubject(): ReplaySubject<CountedAndPaginated<Project>> {
    return this.projectsListSubject;
  }
}