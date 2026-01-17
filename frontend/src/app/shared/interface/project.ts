import { Dictionary } from './dictionary';

export interface Project {
  uuid: string;
  name: string;
  description?: string;
  type: Dictionary;
  status: Dictionary;
  createdAt?: string;
}

export interface ProjectMember {
  uuid: string;
  fullName: string;
}

