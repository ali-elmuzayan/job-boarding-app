import { motion } from "framer-motion";
import { cn } from "@/lib/utils";

interface AuthLayoutProps {
    children: React.ReactNode;
    className?: string;
}

export default function AuthLayout({ children, className }: AuthLayoutProps) {
    return (
        <div className="min-h-screen w-full flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-950 p-4">
            {/* Animated Card Wrapper */}
            <motion.div
                initial={{ opacity: 0, y: 40 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.6, ease: "easeOut" }}
                className={cn("w-full max-w-sm", className)}
            >
                {children}
            </motion.div>
        </div>
    );
}
