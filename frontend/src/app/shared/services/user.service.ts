import {Inject, Injectable} from '@angular/core';
import {HttpClient} from '@angular/common/http';
import {FilterService} from './filter.service';
import {DOCUMENT} from '@angular/common';
import {Observable, ReplaySubject, Subject} from 'rxjs';
import {Uuid} from '../interface/response/uuid';
import {first, take} from 'rxjs/operators';
import {User} from '../interface/user';
import {CountedAndPaginated} from '../interface/response/counted-and-paginated';
import {ListResponse} from '../interface/response/list-response';

@Injectable({
  providedIn: 'root'
})
export class UserService {
  private readonly userListSubject: ReplaySubject<CountedAndPaginated<User>> = new ReplaySubject<CountedAndPaginated<User>>(1);
  private readonly userNotCountedListSubject: ReplaySubject<ListResponse<User>> = new ReplaySubject<ListResponse<User>>(1);

  constructor(
    private httpClient: HttpClient,
    private filterService: FilterService,
    @Inject(DOCUMENT) private document: Document,
  ) { }

  public sendForm(formData: object, userId?: string): Observable<Uuid> {
    if (userId) {
      return this.httpClient.put(`/rest/api/user/${userId}`, formData)
        .pipe(
          take(1)
        ) as Observable<Uuid>;
    } else {
      return this.httpClient.post('/rest/api/user', formData)
        .pipe(
          take(1)
        ) as Observable<Uuid>;
    }
  }

  public get(userId: string): Observable<User> {
    return this.httpClient.get(`/rest/api/user/${userId}`)
      .pipe(first()) as Observable<User>;
  }
  async getUsersSequentially(userIds: string[]): Promise<User[]> {
    const users: User[] = [];
    for (const userId of userIds) {
      try {
        const user = await this.get(userId).toPromise();
        users.push(user);
      } catch (error) {
        console.error(`Error fetching data for userId ${userId}:`, error);
      }
    }
    return users;
  }


  public loadList(page: number, pageSize: number, filters: object): void {
    this.httpClient.get(`/rest/api/user?page=${page + 1}&pageSize=${pageSize}&` + this.filterService.parseFilters(filters))
      .pipe(
        first()
      )
      .subscribe((result: CountedAndPaginated<User>) => {
        this.userListSubject.next(result);
      });
  }

  public loadNotCountedList(page: number, pageSize: number, filters: object, observable?: Subject<ListResponse<User>>): void {
    this.httpClient
      .get(`/rest/api/user?disableCount=1&page=${page + 1}&pageSize=${pageSize}&` + this.filterService.parseFilters(filters))
      .pipe(take(1))
      .subscribe((result: ListResponse<User>) => {
        if (observable) {
          observable.next(result);
        } else {
          this.userNotCountedListSubject.next(result);
        }
      });
  }

  public getUserListSubject(): ReplaySubject<CountedAndPaginated<User>> {
    return this.userListSubject;
  }

  public getUserNotCountedListSubject(): ReplaySubject<ListResponse<User>> {
    return this.userNotCountedListSubject;
  }

  public downloadReport(filters: object): void {
    this.document.location.href = `/rest/api/user/method/report?` + this.filterService.parseFilters(filters);
  }

  updatePermissions(userId: string, formData: any): Observable<any> {
    return this.httpClient.put(`/rest/api/user/${userId}/permissions`, formData)
      .pipe(first());
  }

  changePassword(formData: object): Observable<any> {
    return this.httpClient.post(`/rest/api/changePassword`, formData)
      .pipe(first());
  }

  getUserPermissions(uuid: string): Observable<any> {
    return this.httpClient.get(`/rest/api/user/${uuid}/permissions`)
      .pipe(first());
  }

  updateProfile(rawValue: object): Observable<any> {
    return this.httpClient.put(`/rest/api/profile`, rawValue)
      .pipe(first());
  }
}
