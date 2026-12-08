<?php

namespace App\Exam\Voter;

use App\Exam\Entity\ExamPrintTemplate;
use Override;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class ExamPrintTemplateVoter extends Voter {

    public const string New = 'new-exam-print-template';
    public const string Edit = 'edit';
    public const string Remove = 'remove';

    public function __construct(
        private readonly AccessDecisionManagerInterface $decisionManager
    ) {

    }

    #[Override]
    protected function supports(string $attribute, mixed $subject): bool {
        return $attribute === self::New
            || ($subject instanceof ExamPrintTemplate && in_array($attribute, [self::Edit, self::Remove]));
    }

    #[Override]
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool {
        return $this->decisionManager->decide($token, ['ROLE_EXAMS_ADMIN']);
    }
}
