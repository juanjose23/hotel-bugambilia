import { Check } from 'lucide-react';
import { Badge } from '@/modules/shared/components/ui/badge';
import { Button } from '@/modules/shared/components/ui/button';
import { Card, CardContent } from '@/modules/shared/components/ui/card';
import { cn } from '@/modules/shared/utils/clases';

export interface StepItem {
    num: number;
    title: string;
    subtitle?: string;
}

export interface CompactBookingProgressProps {
    steps: StepItem[];
    currentStep: number;
    onStepClick?: (stepNumber: number) => void;
    className?: string;
}

export const CompactBookingProgress = ({
    steps,
    currentStep,
    onStepClick,
    className = '',
}: CompactBookingProgressProps) => {
    const totalSteps = steps.length;
    const progressPercent = Math.round(
        ((currentStep - 1) / (totalSteps - 1 || 1)) * 100,
    );

    const activeStepData = steps.find((s) => s.num === currentStep) || steps[0];

    return (
        <Card className={cn('bg-card/80 backdrop-blur-md', className)}>
            <CardContent className="p-4">
                <div className="flex items-center justify-between text-xs">
                    <div className="flex items-center gap-2">
                        <Badge className="size-5 rounded-full p-0 text-[10px]">
                            {currentStep}
                        </Badge>
                        <span className="font-semibold text-foreground">
                            {activeStepData?.title}
                        </span>
                        {activeStepData?.subtitle && (
                            <span className="hidden text-muted-foreground sm:inline">
                                — {activeStepData.subtitle}
                            </span>
                        )}
                    </div>
                    <span className="text-xs font-medium text-muted-foreground tabular-nums">
                        Paso {currentStep} de {totalSteps} ({progressPercent}%)
                    </span>
                </div>

                <div
                    className="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-muted"
                    role="progressbar"
                    aria-valuenow={progressPercent}
                    aria-valuemin={0}
                    aria-valuemax={100}
                    aria-label={`Progreso del flujo de reserva: ${progressPercent}%`}
                >
                    <div
                        className="h-full rounded-full bg-primary transition-all duration-300 ease-out"
                        style={{ width: `${progressPercent}%` }}
                    />
                </div>

                <ol
                    role="list"
                    className="mt-2.5 hidden grid-flow-col justify-between gap-1 sm:grid"
                >
                    {steps.map((step) => {
                        const isPassed = step.num < currentStep;
                        const isCurrent = step.num === currentStep;
                        const isClickable =
                            Boolean(onStepClick) && step.num <= currentStep;

                        return (
                            <li
                                key={step.num}
                                className="flex items-center gap-1.5"
                            >
                                <Button
                                    type="button"
                                    variant={isCurrent ? 'secondary' : 'ghost'}
                                    size="xs"
                                    disabled={!isClickable}
                                    onClick={() =>
                                        isClickable && onStepClick?.(step.num)
                                    }
                                    aria-current={
                                        isCurrent ? 'step' : undefined
                                    }
                                    className={cn(
                                        'h-7 gap-1.5 px-2.5 text-[11px] font-semibold',
                                        isCurrent && 'text-primary',
                                        !isCurrent &&
                                            isPassed &&
                                            'text-foreground hover:text-primary',
                                    )}
                                >
                                    <span
                                        className={cn(
                                            'flex size-4 items-center justify-center rounded-full text-[9px] font-bold',
                                            isCurrent
                                                ? 'bg-primary text-primary-foreground'
                                                : isPassed
                                                  ? 'bg-muted-foreground/20 text-foreground'
                                                  : 'bg-muted text-muted-foreground/60',
                                        )}
                                    >
                                        {isPassed ? (
                                            <Check className="size-2.5 stroke-[3]" />
                                        ) : (
                                            step.num
                                        )}
                                    </span>
                                    <span>{step.title}</span>
                                </Button>
                            </li>
                        );
                    })}
                </ol>
            </CardContent>
        </Card>
    );
};

export default CompactBookingProgress;
