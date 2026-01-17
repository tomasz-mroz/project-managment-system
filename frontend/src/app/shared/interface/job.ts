export interface Job {
  uuid: string;
  commandClass: string;
  parameters: any;
  runTries: number;
  progress: number;
  success: boolean;
  exitCode?: number;
  fileLocation?: string;
  fileName?: string;
  output?: string;
}
