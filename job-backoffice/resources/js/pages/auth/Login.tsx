import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from "@/components/ui/card";
import { Form } from "@inertiajs/react";
import { Label } from "@/components/ui/label";
import { Input } from "@/components/ui/input";
import { Button } from "@/components/ui/button";
import AuthLayout from "@/layouts/AuthLayout";
export default function Login() {
    return (
        <AuthLayout>
            <Card className="max-w-3xl mx-auto ">
                <CardHeader>
                    <CardTitle>Login to your account</CardTitle>
                </CardHeader>
                <Form method="post" action="/admin/login" className="space-y-4">
                    <CardContent>
                        <div>
                            <Label
                                htmlFor="email"
                                className="block mb-1 font-medium"
                            >
                                Email
                            </Label>
                            <Input
                                id="email"
                                name="email"
                                type="email"
                                required
                            />
                        </div>
                        <div>
                            <Label
                                htmlFor="password"
                                className="block mb-1 font-medium"
                            >
                                Password
                            </Label>
                            <Input
                                id="password"
                                name="password"
                                type="password"
                                required
                            />
                        </div>
                    </CardContent>
                    <CardFooter className="flex flex-col gap-2">
                        <Button type="submit" className="w-full">
                            Login
                        </Button>
                        <Button variant="outline" className="w-full">
                            Login with Google
                        </Button>
                    </CardFooter>
                </Form>
            </Card>
        </AuthLayout>
    );
}
