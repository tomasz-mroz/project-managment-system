export interface Permission {
  read?: boolean;
  write?: boolean;
  delete?: boolean;
  admin_root?: boolean;
}

export interface UserPermissions {
  project: Permission;
  task: Permission;
  documentation: Permission;
}
