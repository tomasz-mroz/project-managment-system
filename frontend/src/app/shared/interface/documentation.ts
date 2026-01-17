import { Task } from './task';
import { User } from './user';
import {Attachments} from "./attachments";


export interface Documentation {
  uuid: string;
  name: string;
  createdAt: string;
  data: string;
  updatedAt?: string;
  createdBy: User;
  task: Task;
  ctaLink?: string;
  ctaHeadline?: string;
  ctaText?: string;
  shortContent: string;
  longContent?: string;
  attachments?: Attachments[];
}

