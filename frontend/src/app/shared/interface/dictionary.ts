export interface Dictionary {
  id: number;
  type: string;
  key: string;
  name: string;
  color?: string;
  order?: number;
  valueType?: string;
  secured: boolean;
  note?: string;
}