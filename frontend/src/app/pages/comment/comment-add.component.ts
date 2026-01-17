import {Component, Input, OnInit} from '@angular/core';
import {FormArray, FormBuilder, FormControl, FormGroup, Validators} from "@angular/forms";
import {MatDialogRef} from "@angular/material/dialog";
import {CommentAddDialogComponent} from "../comment-add-dialog/comment-add-dialog.component";
import {ReplaySubject} from "rxjs";
import {UserPermissions} from "../../../shared/interface/user-permissions";
import {AuthService} from "../../../shared/services/auth.service";
import {HttpErrorResponse} from "@angular/common/http";
import {MatSnackBar} from "@angular/material/snack-bar";
import {FormHelperService} from "../../../shared/services/form-helper.service";
import {CommentService} from "../../../shared/services/comment.service";

@Component({
  selector: 'app-comment-add',
  templateUrl: './comment-add.component.html',
  styleUrls: ['./comment-add.component.scss']
})
export class CommentAddComponent implements OnInit {
  @Input() dialogRef?: MatDialogRef<CommentAddDialogComponent>;
  commentForm: FormGroup;
  processingRequest = false;
  errors: any = {};
  userPermissions: ReplaySubject<UserPermissions>;


  constructor(
    private fb: FormBuilder,
    private auth: AuthService,
    private snack: MatSnackBar,
    private commentService: CommentService,
    private formHelper: FormHelperService,
  ) {
    this.userPermissions = this.auth.getUserPermissions();


    this.commentForm = fb.group({
      commentData: fb.control('', [Validators.required]),
    });
  }

  ngOnInit(): void {
  }

  sendForm(): void {
    this.processingRequest = true;

    this.commentService.commentAdd(this.commentForm.getRawValue())
      .subscribe(() => {
        this.snack.open('Pomyślnie dodano komentarz', '', {
          duration: 2000,
        });
        this.processingRequest = false;
        this.dialogRef.close();
      }, (error: HttpErrorResponse) => {
        this.processingRequest = false;
        this.snack.open('Podczas dodawania komentarza wystąpił błąd', error.status.toString(), {
          duration: 2000,
        });
        if (error.status === 400) {
          this.errors = error.error.error.list;
          this.formHelper.setBackendErrorState(this.commentForm, this.errors);
        }
      })
    ;
  }

  cancel(): void {
    this.dialogRef.close();
  }
}
