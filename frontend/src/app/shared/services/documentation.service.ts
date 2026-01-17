import { Injectable } from '@angular/core';
import { HttpClient, HttpErrorResponse } from '@angular/common/http';
import { Observable, ReplaySubject, throwError } from 'rxjs';
import { catchError, first, take } from 'rxjs/operators';
import { Documentation } from '../interface/documentation';
import { Uuid } from '../interface/response/uuid';
import { CountedAndPaginated } from '../interface/response/counted-and-paginated';
import {FilterService} from "./filter.service";

@Injectable({
  providedIn: 'root'
})
export class DocumentationService {
  private readonly documentationssListSubject: ReplaySubject<CountedAndPaginated<Documentation>>
    = new ReplaySubject<CountedAndPaginated<Documentation>>(1);

  constructor(
    private httpClient: HttpClient,
    private filterService: FilterService,
  ) {}

  public loadList(page: number, pageSize: number, filters: object, sort?: { sortBy?: string, sortOrder?: string }): void {
    const sortBy = sort?.sortBy || 'createdAt';
    const sortOrder = sort?.sortOrder || 'ASC';

    this.httpClient.get(`/rest/api/documentation?page=${page + 1}&pageSize=${pageSize}&sortBy=${sortBy}&sortOrder=${sortOrder}&` + this.filterService.parseFilters(filters))
      .pipe(take(1))
      .subscribe((result: CountedAndPaginated<Documentation>) => {
        this.documentationsListSubject.next(result);
      });
  }

  public getDocumentation(uuid: string): Observable<Documentation> {
    return this.httpClient.get(`/rest/crm/documentation/${uuid}`)
      .pipe(first()) as Observable<Documentation>;
  }

  public addDocumentation(formData: object): Observable<Uuid> {
    return this.httpClient.post<Uuid>('/rest/api/documentation', formData)
      .pipe(take(1));
  }

  public updateDocumentation(uuid: string, updatedDocumentation: Partial<Documentation>): Observable<Documentation> {
    return this.httpClient.put<Documentation>(`/rest/api/documentation/${uuid}`, updatedDocumentation)
      .pipe(first());
  }

  public deleteDocumentation(uuid: string): Observable<any> {
    return this.httpClient.delete(`/rest/api/documentation/${uuid}`)
      .pipe(first());
  }

  downloadReport(filters: object): Observable<Uuid> {
    return this.httpClient.post(`/rest/api/documentation/method/report?` + this.filterService.parseFilters(filters), {})
      .pipe(first()) as Observable<Uuid>;
  }

  public getDocumentationsListSubject(): ReplaySubject<CountedAndPaginated<Documentation>> {
    return this.documentationsListSubject;
  }
}
