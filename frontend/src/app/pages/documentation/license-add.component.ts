import {Component, EventEmitter, Input, OnInit, Output} from '@angular/core';
import {ActivatedRoute, Router} from "@angular/router";
import {FormHelperService} from "../../../../shared/services/form-helper.service";
import {MatSnackBar} from "@angular/material/snack-bar";
import {MatDialog} from "@angular/material/dialog";
import {AuthService} from "../../../../shared/services/auth.service";
import {FormArray, FormBuilder, FormControl, FormGroup, Validators} from "@angular/forms";
import moment from "moment/moment";
import {DocumentationService} from "../../../../shared/services/documentation.service";
import {HttpErrorResponse} from "@angular/common/http";
import {Observable, of, ReplaySubject} from "rxjs";
import {Post} from "../../../../shared/interface/post";
import {delay, filter, first, takeUntil, tap} from "rxjs/operators";
import {Tag} from "../../../../shared/interface/tag";
import {AngularEditorConfig} from "@kolkov/angular-editor";
import {NgxImageCompressService} from "ngx-image-compress";
import {DOC_ORIENTATION} from "ngx-image-compress/lib/models/DOC_ORIENTATION";
import {Uuid} from "../../../../shared/interface/response/uuid";
import {Attachments} from "../../../../shared/interface/attachments";
import {ConfirmDialogComponent} from "../../../../shared/components/confirm-dialog/confirm-dialog.component";
import * as uuid from 'uuid';
import {ArrayValidators} from "../../../../shared/validator/array-validators";
import {EmailAddress} from "../../../../shared/interface/email-address";
import {PostDetails} from "../../../../shared/interface/post-details";
import {TagService} from "../../../../shared/services/tag.service";
import {TagUsers} from "../../../../shared/interface/tag-users";
import {UsersDialogComponent} from "../../../../shared/components/users-dialog/users-dialog.component";
import {User} from "../../../../shared/interface/user";
import {UserService} from "../../../../shared/services/user.service";
import {CdkDragDrop, moveItemInArray} from '@angular/cdk/drag-drop';
import {el} from "@fullcalendar/core/internal-common";
import {PermissionTagsService} from "../../../../shared/services/permission-tags.service";

@Component({
  selector: 'app-documentation-add',
  templateUrl: './documentation-add.component.html',
  styleUrls: ['./documentation-add.component.scss']
})
export class DocumentationAddComponent implements OnInit {

  @Input() maxSize = 2100000;
  @Input() documentationObject?: Documentation;
  @Input() documentation?: Observable<Documentation>;
  @Output() closeModification = new EventEmitter<any>();

  editorConfig: AngularEditorConfig = {
    editable: true,
    spellcheck: true,
    height: '400px',
    minHeight: '400px',
    maxHeight: '400px',
    width: 'auto',
    minWidth: '0',
    translate: 'yes',
    enableToolbar: true,
    showToolbar: true,
    placeholder: 'Wprowadź treść ...',
    defaultParagraphSeparator: '',
    defaultFontName: '',
    defaultFontSize: '',
    fonts: [
      {class: 'arial', name: 'Arial'},
      {class: 'times-new-roman', name: 'Times New Roman'},
      {class: 'calibri', name: 'Calibri'},
      {class: 'comic-sans-ms', name: 'Comic Sans MS'}
    ],
    sanitize: false,
    toolbarPosition: 'top',
    toolbarHiddenButtons: [
      [],
      ['fontName', 'inline-block'],
      [
        'insertVideo',
        'insertImage',
        'insertHorizontalRule'
      ]
    ]
  };

  documentationForm: FormGroup;
  todayDate: string;
  documentationNameControl: FormControl;
  typeControl: FormControl;
  startAtControl: FormControl;
  endAtControl: FormControl;
  statusControl: FormControl;
  shortContentControl: FormControl;
  longContentControl: FormControl;
  ctaButtonControl: FormControl;
  ctaLinkControl: FormControl;
  ctaHeadlineControl: FormControl;
  ctaTextControl: FormControl;
  fileControl: FormControl;
  startsAtTimeControl: FormControl;
  endsAtTimeControl: FormControl;
  fileShortControl: FormControl;
  contentShortControl: FormControl;
  fileLongControl: FormControl;
  contentLongControl: FormControl;
  fileAttachmentControl: FormControl;
  contentAttachmentControl: FormControl;
  haveLongAttachment = false;
  haveShortAttachment = false;
  haveAttachmentAttachment = false;
  documentationAdd = false;
  documentationDetails: FormGroup[] = [];
  userFormArray: FormGroup[] = [];
  errors: any = {};
  header = null;
  initializeStart = false;
  contractOnlyKeys = [];
  fileShortEdit = false;

  private destroyed$: ReplaySubject<boolean> = new ReplaySubject<boolean>(1);
  private initialized: ReplaySubject<boolean> = new ReplaySubject<boolean>(1);


  constructor(
    private fb: FormBuilder,
    private router: Router,
    private formHelper: FormHelperService,
    private snack: MatSnackBar,
    private dictService: DictService,
    private dialog: MatDialog,
    private authService: AuthService,
    private documentationService: DocumentationService,
    private imageCompress: NgxImageCompressService,
    private userService: UserService,
  ) {
    this.documentationForm = fb.group({
      documentationName: this.documentationNameControl = this.fb.control('', [Validators.required]),
      type: this.typeControl = this.fb.control('', [Validators.required]),
      startAt: this.startAtControl = this.fb.control('', [Validators.required]),
      endAt: this.endAtControl = this.fb.control(''),
      shortContent: this.shortContentControl = this.fb.control('', [ Validators.maxLength(500)] ),
      longContent: this.longContentControl = this.fb.control(''),
      ctaButton: this.ctaButtonControl = this.fb.control(''),
      ctaLink: this.ctaLinkControl = this.fb.control(''),
      ctaHeadline: this.ctaHeadlineControl = this.fb.control(''),
      ctaText: this.ctaTextControl = this.fb.control(''),
      status: this.statusControl = this.fb.control(''),
      startsAtTime: this.startsAtTimeControl = fb.control('06:00'),
      endsAtTime: this.endsAtTimeControl = fb.control('06:00' ),
      fileShort: this.fileShortControl = fb.control([]),
      filenameShort: fb.control(''),
      contentShort: this.contentShortControl = fb.control(''),
      fileLong: this.fileLongControl = fb.control(''),
      filenameLong: fb.control(''),
      contentLong: this.contentLongControl = fb.control(''),
      fileAttachment: this.fileAttachmentControl = fb.control([]),
      filenameAttachment: fb.control(''),
      contentAttachment: this.contentAttachmentControl = fb.control(''),
      documentationDetails:  fb.array(this.documentationDetails),
      users: fb.array(this.userFormArray),
    });
    this.startAtControl.setValue(moment());
  }

  ngOnInit(): void {

    if (this.documentation) {
      this.documentation
        .pipe(takeUntil(this.destroyed$))
        .subscribe((documentation: Documentation) => {
          this.documentationObject = documentation;
          this.initialize(documentation);
        });
    }

    this.fileShortControl.valueChanges
      .pipe(
        takeUntil(this.destroyed$),
      )
      .subscribe((file: File[]) => {
        this.fileShortEdit = false;
        if ( file) {
        file.forEach((fileToRead: File) => {
          this.documentationForm.get('filenameShort').setValue(this.documentationForm.get('filenameShort').value +
            (this.documentationForm.get('filenameShort').value ? ', ' : '') +
            fileToRead.name);
          this.documentationForm.get('contentShort').reset('');
          const reader = new FileReader();
          reader.readAsDataURL(fileToRead);

          //
          reader.onload = () => {
            const image = reader.result.toString();
            const orientation: DOC_ORIENTATION = 3;
            this.imageCompress
              .compressFile(image, orientation, 90, 80, 1024, 1024) // 50% ratio, 50% quality
              .then(compressedImage => {
                this.documentationForm.get('contentShort').setValue(
                  this.documentationForm.get('contentShort').value +
                  (this.documentationForm.get('contentShort').value ? ', ' : '') +
                  (/base64,(.+)/.exec(compressedImage)[1])
                );
              });
          };
        });
        }
      });

    this.fileLongControl.valueChanges
      .pipe(
        takeUntil(this.destroyed$),
      )
      .subscribe((file: File[]) => {
        if ( file) {
        file.forEach((fileToRead: File) => {
          this.documentationForm.get('filenameLong').setValue(this.documentationForm.get('filenameLong').value +
            (this.documentationForm.get('filenameLong').value ? ', ' : '') +
            fileToRead.name);
          this.documentationForm.get('contentLong').reset('');
          const reader = new FileReader();
          reader.readAsDataURL(fileToRead);
          reader.onload = () => {
            const image = reader.result.toString();
            const orientation: DOC_ORIENTATION = 3;
            this.imageCompress
              .compressFile(image, orientation, 90, 80, 2500, 2500) // 50% ratio, 50% quality
              .then(compressedImage => {
                this.documentationForm.get('contentLong').setValue(
                  this.documentationForm.get('contentLong').value +
                  (this.documentationForm.get('contentLong').value ? ', ' : '') +
                  (/base64,(.+)/.exec(compressedImage)[1])
                );
              });
          };
        });
        }
      });

    this.fileAttachmentControl.valueChanges
      .pipe(
        takeUntil(this.destroyed$),
      )
      .subscribe((file: File[]) => {
        if ( file) {
          file.forEach((fileToRead: File) => {
            this.documentationForm.get('filenameAttachment').setValue(this.documentationForm.get('filenameAttachment').value +
              (this.documentationForm.get('filenameAttachment').value ? ', ' : '') +
              fileToRead.name);
            this.documentationForm.get('contentAttachment').reset('');
            const reader = new FileReader();
            reader.readAsDataURL(fileToRead);
            reader.onload = () => {
              this.documentationForm.get('contentAttachment').setValue(
                this.documentationForm.get('contentAttachment').value +
                (this.documentationForm.get('contentAttachment').value ? ', ' : '') +
                (/base64,(.+)/.exec(reader.result.toString())[1])
              );
            };
          });
        }
      });

  initialize(documentation: Documentation): void {
    of(documentation)
      .pipe(
        delay(0),
        tap(() => {
          this.fileShortEdit = true;
          this.initializeStart = true;
          this.documentationForm.reset({
            documentationName: documentation.Name,
            type: documentation.type.id,
            startAt:  moment(documentation.startAt),
            endAt: moment(documentation.endAt),
            shortContent: documentation.shortContent,
            longContent: documentation.longContent,
            status:  documentation.status.id,
            filenameShort: '',
            contentShort: '',
            fileLong: [],
            filenameLong: '',
            contentLong: '',
            fileAttachment: [],
            filenameAttachment: '',
            fileShort: [] ,
            contentAttachment: '',
          });
          documentation.documentationDetails.sort(  (a, b) => a.documentationDetailIndex - b.documentationDetailIndex );


          documentation.documentationDetails.forEach((details: DocumentationDetails) => this.addDocumentationDetails(
            details.documentationDetailType, details.documentationDetailUuid, details.documentationDetailCtaButton, details.documentationDetailCtaLink,
              details.documentationDetailFileLocation, details.documentationDetailText, details.documentationDetailIndex, details.documentationTableColumn,
              details.documentationDetailTextSecond,  details.documentationDetailTextThird, false, details.documentationDetailMovieLink),
          );

          documentation.users
            .forEach((user: TagUsers) => {
              this.addUsers(false, user.usersUuid, user.usersName,
                user.usersPosition, user.usersPhone, user.usersEmail);
            });

          documentation.attachments.forEach((attachment: Attachments) => {
            if (attachment.type.key === 'short'){
              this.haveShortAttachment = true;
            }
            if (attachment.type.key === 'long'){
              this.haveLongAttachment = true;
            }
            if (attachment.type.key === 'attachment'){
              this.haveAttachmentAttachment = true;
            }
          });
            this.startsAtTimeControl.setValue(this.documentationForm?.get('startAt')?.value?.format('HH:mm'));
            this.endsAtTimeControl.setValue(this.documentationForm?.get('endAt')?.value?.format('HH:mm'));
        }),
        delay(0),
        tap(() => this.initialized.next(true))
      ).subscribe();
  }

  cancel(): void {
   if (!this.documentationObject) {
      this.router.navigate(['/dokumentacja/lista']);
    } else {
      this.closeModification.emit();
    }
  }

  sendForm(published: boolean): void {
    if (this.documentationForm.get('fileShort').value.length === 0 ) {
      this.documentationForm.get('filenameShort').setValue(null);
      this.documentationForm.get('contentShort').setValue(null);
    }
    if (this.documentationForm.get('fileAttachment').value.length === 0 ) {
      this.documentationForm.get('filenameAttachment').setValue(null);
      this.documentationForm.get('contentAttachment').setValue(null);
    }

    this.updateUsersFormArray();
    this.documentationAdd = true;
    const formData: any = {...this.documentationForm.value};

    if (this.startAtControl.value )
    {
      formData.startAt = moment(this.startAtControl.value.format('YYYY-MM-DD')
        +  this.startsAtTimeControl.value, 'YYYY-MM-DDHH:mm');
      formData.startAt.utc();
    }
    if (this.endAtControl.value )
    {
      formData.endAt = moment(this.endAtControl.value.format('YYYY-MM-DD')
        +  this.endsAtTimeControl.value, 'YYYY-MM-DDHH:mm');
      formData.endAt.utc();
    }


    if (!this.documentationForm.valid) {
      this.documentationForm.markAllAsTouched();
      this.snack.open('Wypełnij lub popraw wszystkie wymagane pola', '', {
        duration: 2000,
      });
      this.documentationForm = false;
      return;
    }
    if (published)
    {
      this.dictService.getId(DOCUMENTATION_STATUS_PUBLISHED, DICT_TYPE_DOCUMENTATION_STATUS)
        .subscribe((dictId: number) => formData.status = dictId);
    } else {
      this.dictService.getId(DOCUMENTATION_STATUS_SKETCH, DICT_TYPE_DOCUMENTATION_STATUS)
        .subscribe((dictId: number) => formData.status = dictId);
    }
    this.documentationService.send(formData,this.documentationObject ? this.documentationObject.uuid : null )
      .pipe(
        first()
     )
      .subscribe((response: Uuid) => {
        this.snack.open(this.postObject ? 'Pomyślnie zaktualizowano' : 'Pomyślnie utworzono', '', {
          duration: 2000,
        });
        this.documentationAdd = false;
        if (!this.documentationObject  ) {
          this.router.navigate(['/dokumentacja/szczegoly/', response.uuid]);
        } else {
          this.closeModification.emit();
        }

      }, (error: HttpErrorResponse) => {
        this.snack.open('Podczas dodawania wystąpił błąd', error.status.toString(), {
          duration: 2000,
        });
        this.documentationAdd = false;
   });
  }

  deleteAttachment(attachment: Attachments): void {
    const dialogRef = this.dialog.open(ConfirmDialogComponent, {
      width: '500px',
      data: {text: 'Czy na pewno chcesz usunąć załącznik?'},
    });

    dialogRef.afterClosed().subscribe(result => {
      if (result) {
        this.documentationService.deleteAttachment(attachment.uuid)
          .subscribe(() => {
            this.snack.open('Pomyślnie usunięto załącznik', '', {duration: 2000});
          });
      }
    });
  }

  downloadAttachment(attachment: Attachments): void {
    this.documentationService.downloadAttachment(attachment.uuid);
  }

  onPaste(event: ClipboardEvent, short: boolean) {
    event.preventDefault();

    const clipboardData = event.clipboardData;
    let pastedText = clipboardData?.getData('text') || '';

    const plainText = pastedText.replace(/<\/?[^>]+(>|$)/g, '');

    const currentValue = this.shortContentControl.value || '';

    const availableSpace = 500 - currentValue.length;

    const textToInsert = plainText.substring(0, availableSpace);
    if (short){
      document.execCommand('insertText', false, textToInsert);
    }else
    {
      document.execCommand('insertText', false, plainText);
    }
  }

  
  updateUsersFormArray(): void {
    this.postForm.setControl('users', this.fb.array( this.userFormArray));
  }

  removeUsers(index: number): void {
    this.userFormArray.splice(index, 1);
    this.updateUsersFormArray();
  }

  downloadAttachmentFile(fileLocation: string, fileName: string): void {
    this.postService.downloadAttachmentFile(fileLocation, fileName);
  }

}
