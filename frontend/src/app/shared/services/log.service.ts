import { Injectable } from '@angular/core';
import {Observable, ReplaySubject} from 'rxjs';
import {CountedAndPaginated} from '../interface/response/counted-and-paginated';
import {Log} from '../interface/log';
import {first} from 'rxjs/operators';
import {HttpClient} from '@angular/common/http';

@Injectable({
  providedIn: 'root'
})
export class LogService {
  private readonly logListSubject: ReplaySubject<CountedAndPaginated<Log>> = new ReplaySubject<CountedAndPaginated<Log>>(1);

  constructor(
    private httpClient: HttpClient,
  ) {
  }

  public getLogListSubject(): ReplaySubject<CountedAndPaginated<Log>> {
    return this.logListSubject;
  }

  // public loadPartnerLogList(partnerId: string, page: number, pageSize: number): void {
  //   this.httpClient.get(`/rest/crm/partner/${partnerId}/log?page=${page + 1}&pageSize=${pageSize}`)
  //     .pipe(
  //       first()
  //     )
  //     .subscribe((result: CountedAndPaginated<Log>) => {
  //       this.logListSubject.next(result);
  //     }, () => this.resetSubject());
  // }


  private resetSubject(): void {
    this.logListSubject.next({items: [], pagination: {total: 0, pageSize: 0, thisPageSize: 0, currentPage: 1}});
  }

}
