<?php

namespace scripts;

use DateTimeImmutable;
use Drenso\DeployerBundle\Enum\RunTypeEnum;
use Drenso\DeployerBundle\Scripts\DeploymentScript;
use Drenso\Shared\Deployment\HttpEnvVarValidator;

class ValidateHttpEnvVars extends DeploymentScript
{
  public function run(): int
  {
    return new HttpEnvVarValidator($this->output, $this->getParameter('kernel.project_dir'))();
  }

  public function timestamp(): DateTimeImmutable
  {
    return new DateTimeImmutable('2026-12-11T10:33:34+00:00');
  }

  public function getRunType(): RunTypeEnum
  {
    return RunTypeEnum::POST;
  }

  public function runOnce(): bool
  {
    return false;
  }
}
