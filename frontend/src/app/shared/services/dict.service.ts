// import { Injectable } from '@angular/core';
// import {HttpClient} from '@angular/common/http';
// import {Observable, ReplaySubject} from 'rxjs';
// import {Dictionary} from '../interface/dictionary';
// import {first} from 'rxjs/operators';
// import {ListResponse} from '../interface/response/list-response';
// import {ex} from "@fullcalendar/core/internal-common";
//
// // export const DICT_TYPE_INSURANCE_TYPE = 'insurance_type';
// // export const INSURANCE_TYPE_ASSETS = 'assets';
//
//
// @Injectable({
//   providedIn: 'root'
// })
// export class DictService {
//   loaded = false;
//
//   private readonly dictSubject: ReplaySubject<Array<Dictionary>> = new ReplaySubject();
//
//   constructor(
//     private httpClient: HttpClient,
//   ) {
//     this.loadDict();
//   }
//
//   public loadDict(): void {
//     this.httpClient.get('/rest/crm/dictionary')
//       .pipe(first())
//       .subscribe((response: ListResponse<Dictionary>) => {
//         this.dictSubject.next(response.items);
//         this.loaded = true;
//       });
//   }
//
//   public getDictSubject(): ReplaySubject<Array<Dictionary>> {
//     return this.dictSubject;
//   }
//
//   public getKey(id: number): Observable<string> {
//     this.loadIfNotLoaded();
//     const keyObservable: ReplaySubject<string> = new ReplaySubject<string>(1);
//
//     this.dictSubject.pipe(first())
//       .subscribe((items: Dictionary[]) => {
//         items.some((el: Dictionary) => {
//           if (el.id === id) {
//             keyObservable.next(el.key);
//             keyObservable.complete();
//             return true;
//           }
//
//           return false;
//         });
//
//         keyObservable.next('');
//         keyObservable.complete();
//       });
//
//     return keyObservable.pipe(first());
//   }
//
//   public getId(key: string, type: string): Observable<number> {
//     this.loadIfNotLoaded();
//     const idObservable: ReplaySubject<number> = new ReplaySubject<number>(1);
//
//     this.dictSubject.pipe(first())
//       .subscribe((items: Dictionary[]) => {
//         items.some((el: Dictionary) => {
//           if (el.key === key && el.type === type) {
//             idObservable.next(el.id);
//             idObservable.complete();
//             return true;
//           }
//
//           return false;
//         });
//
//         idObservable.next(-1);
//         idObservable.complete();
//       });
//
//     return idObservable.pipe(first());
//   }
//
//   public get(key: string, type: string): Observable<Dictionary> {
//     this.loadIfNotLoaded();
//     const idObservable: ReplaySubject<Dictionary> = new ReplaySubject<Dictionary>(1);
//
//     this.dictSubject.pipe(first())
//       .subscribe((items: Dictionary[]) => {
//         items.some((el: Dictionary) => {
//           if (el.key === key && el.type === type) {
//             idObservable.next(el);
//             idObservable.complete();
//             return true;
//           }
//
//           return false;
//         });
//
//         idObservable.next(null);
//         idObservable.complete();
//       });
//
//     return idObservable.pipe(first());
//   }
//
//   public getDict(id: number): Observable<Dictionary> {
//     this.loadIfNotLoaded();
//     const dictObservable: ReplaySubject<Dictionary> = new ReplaySubject<Dictionary>(1);
//
//     this.dictSubject.pipe(first())
//       .subscribe((items: Dictionary[]) => {
//         items.some((el: Dictionary) => {
//           if (el.id === id) {
//             dictObservable.next(el);
//             dictObservable.complete();
//             return true;
//           }
//
//           return false;
//         });
//
//         dictObservable.complete();
//       });
//
//     return dictObservable.pipe(first());
//   }
//
//   private loadIfNotLoaded(): void {
//     if (!this.loaded) {
//       this.loadDict();
//     }
//   }
//
// }
