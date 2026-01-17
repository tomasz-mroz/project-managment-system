// import { Component, EventEmitter, forwardRef, Inject, Input, OnDestroy, OnInit, Output } from '@angular/core';
// import { ReplaySubject } from 'rxjs';
// import { ControlValueAccessor, FormBuilder, FormControl, NG_VALUE_ACCESSOR } from '@angular/forms';
// import { DOCUMENT } from '@angular/common';
// import { debounceTime, distinctUntilChanged, startWith, takeUntil } from 'rxjs/operators';
// import { ListResponse } from '../../interface/response/list-response';
// import { User } from '../../interface/user'; // Interfejs User
// import { UserService } from '../../services/user.service'; // Serwis User
// import { MatSelectChange } from '@angular/material/select';

// @Component({
//   selector: 'app-dict-users',
//   templateUrl: './dict-users.component.html',
//   styleUrls: ['./dict-users.component.scss'],
//   providers: [
//     { provide: NG_VALUE_ACCESSOR, multi: true, useExisting: forwardRef(() => DictUsersComponent) }
//   ]
// })
// export class DictUsersComponent implements OnInit, OnDestroy, ControlValueAccessor {

//   @Input() label: string = 'Użytkownik';
//   @Input() multiple = false;
//   @Input() control: FormControl = null;
//   @Input() required = false;
//   @Input() filterProject: string = null; // Filtrowanie po konkretnym projekcie
//   @Input() filterTask: string = null; // Filtrowanie po tasku
//   @Input() userItems: User[] = null; // Bezpośrednio przekazana lista użytkowników
//   @Output() selectedUser: EventEmitter<User> = new EventEmitter<User>();
//   @Input() minimalDisplay = false;

//   externalControl = true;
//   disabled = false;
//   items: User[] = [];
//   value?: string = null;
//   userFilterCtrl: FormControl;
//   itemsSubject: ReplaySubject<ListResponse<User>> = new ReplaySubject<ListResponse<User>>(1);

//   private destroyed$: ReplaySubject<boolean> = new ReplaySubject<boolean>(1);

//   constructor(
//     private userService: UserService,
//     @Inject(DOCUMENT) private document: Document,
//     private fb: FormBuilder,
//   ) {
//     this.userFilterCtrl = fb.control('');
//   }

//   onChange: any = () => { };
//   onTouched: any = () => { };

//   ngOnInit(): void {
//     if (this.userItems !== null) {
//       this.items = this.userItems;
//     }
//     if (this.control === null) {
//       this.control = new FormControl('');
//       this.externalControl = false;
//     }

//     // Obsługa zmian wartości w kontrolce
//     this.control.valueChanges
//       .pipe(
//         startWith(this.control.value),
//         takeUntil(this.destroyed$)
//       )
//       .subscribe((val: string) => {
//         if (val) {
//           let exists = false;
//           this.items.forEach((user: User) => {
//             if (user.uuid === val) {
//               exists = true;
//             }
//           });

//           if (!exists) {
//             this.userService.loadNotCountedList(0, 9, {
//               in$uuid: val,
//               project: this.filterProject ? this.filterProject : null,
//               task: this.filterTask ? this.filterTask : null,
//             }, this.itemsSubject);
//           }
//         }
//       });

//     // Obsługa filtra wyszukiwania
//     this.userFilterCtrl.valueChanges
//       .pipe(
//         debounceTime(200),
//         distinctUntilChanged(),
//         takeUntil(this.destroyed$)
//       )
//       .subscribe((val) => {
//         if (val) {
//           this.userService.loadNotCountedList(0, 5, {
//             context: val, // Wyszukiwanie po imieniu/nazwisku/emailu
//             project: this.filterProject ? this.filterProject : null,
//             task: this.filterTask ? this.filterTask : null,
//           }, this.itemsSubject);
//         } else if (this.control.value) {
//           this.userService.loadNotCountedList(0, 9, {
//             in$uuid: this.control.value,
//             project: this.filterProject ? this.filterProject : null,
//             task: this.filterTask ? this.filterTask : null,
//           }, this.itemsSubject);
//         }
//       });

//     // Subskrypcja na zmiany listy użytkowników
//     this.itemsSubject
//       .pipe(takeUntil(this.destroyed$))
//       .subscribe((result: ListResponse<User>) => {
//         if (this.userItems === null) {
//           this.items = result.items;
//         } else {
//           this.items = this.userItems;
//         }
//       });

//     // Początkowe ładowanie danych
//     this.loadInitialUsers();
//   }

//   private loadInitialUsers(): void {
//     this.userService.loadNotCountedList(0, 10, {
//       project: this.filterProject ? this.filterProject : null,
//       task: this.filterTask ? this.filterTask : null,
//     }, this.itemsSubject);
//   }

//   ngOnDestroy(): void {
//     this.destroyed$.next(true);
//     this.destroyed$.complete();
//   }

//   registerOnChange(fn: any): void {
//     this.onChange = fn;
//   }

//   registerOnTouched(fn: any): void {
//     this.onTouched = fn;
//   }

//   setDisabledState(isDisabled: boolean): void {
//     if (this.externalControl) {
//       return;
//     }

//     if (isDisabled) {
//       this.control.disable();
//     } else {
//       this.control.enable();
//     }

//     this.disabled = isDisabled;
//   }

//   writeValue(value: any): void {
//     if (this.externalControl) {
//       return;
//     }

//     this.control.setValue(value);
//     this.value = value;
//   }

//   onSelectionChange(e: MatSelectChange): void {
//     this.items.forEach((user: User) => {
//       if (user.uuid === e.value) {
//         this.selectedUser.emit(user);
//       }
//     });

//     this.value = e.value;
//     this.onChange(this.value);
//   }

//   clearValue(): void {
//     this.control.setValue(this.multiple ? [] : '');
//     this.writeValue(this.multiple ? [] : '');
//     this.onChange(this.value);
//   }
// }