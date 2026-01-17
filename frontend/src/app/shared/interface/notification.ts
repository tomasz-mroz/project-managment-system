import {User} from './user';

export interface Notification {
  uuid: string;
  content: string;
  fileName?: string;
  createdAt: string;
  user: User;
  read: boolean;
  readAt?: string;
  linkOption: string[];
  linkValue?: string;
}
