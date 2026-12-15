<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Mandate;

use App\Domain\ValueObject\Structure\StructureType;

/**
 * Reference list of the functions a person may hold in a structure (LOT 01, complement of
 * 14 December 2026, section 2). A function is distinct from the membership (which says the person
 * belongs to the association) and from the habilitation (which says what their account may do).
 * Statutory functions are mandates given by an instance; the others are responsibilities entrusted
 * to a person. No function gives a right on the platform by itself.
 */
enum MandateFunction: string
{
    case President = 'president';
    case SecretaryGeneral = 'secretary_general';
    case Treasurer = 'treasurer';
    case VicePresident = 'vice_president';
    case DeputySecretaryGeneral = 'deputy_secretary_general';
    case DeputyTreasurer = 'deputy_treasurer';
    case BoardMember = 'board_member';
    case EthicsCommitteeMember = 'ethics_committee_member';
    case CollegeRepresentative = 'college_representative';
    case GuaranteeCouncilMember = 'guarantee_council_member';
    case GuaranteeCouncilCoordinator = 'guarantee_council_coordinator';
    case PoleLead = 'pole_lead';
    case ProjectLead = 'project_lead';
    case MissionLead = 'mission_lead';
    case Contributor = 'contributor';
    case ContractedContributor = 'contracted_contributor';

    public function isStatutory(): bool
    {
        return match ($this) {
            self::PoleLead, self::ProjectLead, self::MissionLead, self::Contributor, self::ContractedContributor => false,
            default => true,
        };
    }

    /**
     * Held by one person at a time in a structure.
     */
    public function isSingleHolder(): bool
    {
        return \in_array($this, [self::President, self::SecretaryGeneral, self::Treasurer, self::GuaranteeCouncilCoordinator], true);
    }

    /**
     * The board, the ethics committee and the colleges belong to a national association; the
     * guarantee council to the international structure. Non-statutory functions exist everywhere.
     */
    public function existsIn(StructureType $type): bool
    {
        return match ($this) {
            self::VicePresident, self::DeputySecretaryGeneral, self::DeputyTreasurer, self::BoardMember, self::EthicsCommitteeMember, self::CollegeRepresentative => StructureType::National === $type,
            self::GuaranteeCouncilMember, self::GuaranteeCouncilCoordinator => StructureType::International === $type,
            default => true,
        };
    }
}
