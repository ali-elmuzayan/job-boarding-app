import { ReactNode } from "react";

interface AuthLayoutProps {
    children: ReactNode;
}

export default function AuthLayout({ children }: AuthLayoutProps) {
    return (
        <div className="max-w-3x mx-auto bg-white shadow-m rounded-2xl">
            {children}
        </div>
    );
}
