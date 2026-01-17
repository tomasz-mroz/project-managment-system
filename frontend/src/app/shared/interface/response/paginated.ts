import {Pagination} from './pagination';

export class Paginated<T> {
  items: Array<T>;
  pagination: Pagination;
}
