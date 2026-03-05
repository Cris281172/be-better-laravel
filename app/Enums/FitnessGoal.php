<?php
namespace App\Enums;

enum FitnessGoal: string {
    case LoseWeight = 'lose_weight';
    case BuildMuscle = 'build_muscle';
    case Maintenance = 'maintenance';
}
