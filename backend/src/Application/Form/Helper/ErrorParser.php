<?php


namespace App\Application\Form\Helper;


use Symfony\Component\Form\FormInterface;

class ErrorParser
{
    public function getArray(FormInterface $form)
    {
        return $this->getErrors($form);
    }

    public function getArrayValues(array $data): array
    {
        $result = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                foreach ($this->getArrayValues($value) as $child) {
                    $result[] = $child;
                }
            } else {
                $result[] = $value;
            }
        }

        return $result;
    }

    public function getString(FormInterface $form): string
    {
        $errors =  $this->getErrors($form);

        $string = "";

        foreach ($errors as $error){
            if (is_array($error)){
                $string .= implode(". ",$this->getArrayValues([$error])).". ";
            } else {
                $string .= $error.". ";
            }
        }

        return $string;
    }

    public function getErrors(FormInterface $form, int $iteration = 1)
    {
        $errors = array();

        $i = 0;
        foreach ($form->getErrors() as $error) {
            if ($iteration === 1 and !empty($error->getOrigin()?->getName())) {
                $errors[$error->getOrigin()->getName()] = $error->getMessage();
            } else {
                $errors[$i] = $error->getMessage();
                $i++;
            }
        }

        foreach ($form->all() as $key => $child) {
            /** @var $child FormInterface */
            if ($err = $this->getErrors($child, $iteration+1)) {
                $errors[$key] = $err;
            }
        }

        return $errors;
    }
}
