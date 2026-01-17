import { Task } from './task';
import { User } from './user';


export interface Comment {
  uuid: string;
  createdBy: User;
  createdAt: string;
  data: string;
  task?: Task;
}

