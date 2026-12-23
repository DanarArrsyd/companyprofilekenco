import { useLocale } from '@/hooks/use-locale';

export interface MachineFigure {
    id: number;
    name: string;
    brand?: string | null;
    model?: string | null;
    capacity?: string | null;
    quantity?: number | null;
}

/**
 * Equipment told by its numbers: how many units, then what they are. Shows
 * only what the CMS holds; a machine without a quantity leads with its name.
 */
export function MachineFigures({ machines, className = '' }: { machines: MachineFigure[]; className?: string }) {
    const { t } = useLocale();

    return (
        <ul data-reveal-group className={`grid gap-x-8 gap-y-10 ${className}`}>
            {machines.map((machine) => {
                const type = [machine.brand, machine.model].filter(Boolean).join(' ');

                return (
                    <li key={machine.id} className="border-t border-border pt-5">
                        {machine.quantity ? (
                            <>
                                <p className="flex items-baseline gap-2 text-navy-900">
                                    <span className="font-montserrat text-[3.5rem] font-bold leading-none tracking-tight tabular-nums">{machine.quantity}</span>
                                    <span className="text-body text-slate-700">{t(machine.quantity === 1 ? 'unit' : 'units')}</span>
                                </p>
                                <p className="mt-4 text-body font-semibold text-navy-900">{machine.name}</p>
                            </>
                        ) : (
                            <p className="font-montserrat text-h4 text-navy-900">{machine.name}</p>
                        )}
                        {type && <p className="mt-1 text-small text-slate-700">{type}</p>}
                        {machine.capacity && <p className="mt-1 text-small text-slate-700">{machine.capacity}</p>}
                    </li>
                );
            })}
        </ul>
    );
}
