import {Inject, Injectable} from '@angular/core';
import {HttpClient} from '@angular/common/http';
import {Observable} from 'rxjs';
import {Job} from '../interface/job';
import {first} from 'rxjs/operators';
import {DOCUMENT} from '@angular/common';

@Injectable({
  providedIn: 'root'
})
export class JobService {

  constructor(
    private httpClient: HttpClient,
    @Inject(DOCUMENT) private document: Document,
  ) { }

  public getJob(uuid: string): Observable<Job> {
    return this.httpClient.get(`/rest/api/job/${uuid}`)
      .pipe(first()) as Observable<Job>;
  }

  public downloadFile(uuid: string): void {
    this.httpClient.get(`/rest/api/job/${uuid}/signedUrl`)
      .pipe(first())
      .subscribe((result: any) => {
        this.document.location.href = result.url;
      });
  }
}
