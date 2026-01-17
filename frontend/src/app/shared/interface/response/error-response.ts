export interface ErrorResponse {
  error: ErrorObject;
}

interface ErrorObject {
  text: string;
  list: object;
}
