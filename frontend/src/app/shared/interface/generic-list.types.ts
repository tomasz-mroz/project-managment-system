import { Sort } from '@angular/material/sort';

export interface GenericListResponse<T> {
  items: T[];
  total: number;
}

export interface GenericListService<T> {
  load(
    page: number,
    pageSize: number,
    filters: any,
    sort: Sort
  ): void;
}

export interface GenericColumn<T> {
  key: string;
  header: string;
  sortable?: boolean;
  cell: (row: T) => string;
  link?: (row: T) => any[] | null;
}

export interface GenericFilterConfig {
  name: string;
  type: 'text' | 'date' | 'select';
  label: string;
}
