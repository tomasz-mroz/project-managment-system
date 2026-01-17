import { Injectable } from '@angular/core';
import { HttpClient, HttpErrorResponse } from '@angular/common/http';
import { Observable, ReplaySubject, throwError } from 'rxjs';
import { catchError, first, take } from 'rxjs/operators';
import { Comment } from '../interface/comment';
import { Uuid } from '../interface/response/uuid';
import { CountedAndPaginated } from '../interface/response/counted-and-paginated';
import {FilterService} from "./filter.service";

@Injectable({
  providedIn: 'root'
})
export class CommentService {
  private readonly commentsListSubject: ReplaySubject<CountedAndPaginated<Comment>>
    = new ReplaySubject<CountedAndPaginated<Comment>>(1);

  constructor(
    private httpClient: HttpClient,
    private filterService: FilterService,
  ) {}

  public loadList(page: number, pageSize: number, filters: object, sort?: { sortBy?: string, sortOrder?: string }): void {
    const sortBy = sort?.sortBy || 'meetingDateTime';
    const sortOrder = sort?.sortOrder || 'ASC';

    this.httpClient.get(`/rest/api/comments?page=${page + 1}&pageSize=${pageSize}&sortBy=${sortBy}&sortOrder=${sortOrder}&` + this.filterService.parseFilters(filters))
      .pipe(take(1))
      .subscribe((result: CountedAndPaginated<Comment>) => {
        this.commentsListSubject.next(result);
      });
  }



  public addComment(formData: object): Observable<Uuid> {
    return this.httpClient.post<Uuid>('/rest/api/comment', formData)
      .pipe(take(1));
  }

  public deleteComment(uuid: string): Observable<any> {
    return this.httpClient.delete(`/rest/api/comment/${uuid}`)
      .pipe(first());
  }

}
